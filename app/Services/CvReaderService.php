<?php

namespace App\Services;

/**
 * CvReaderService
 *
 * Lee el contenido de un archivo CV (PDF o DOCX) desde disco
 * y lo devuelve en un formato normalizado para su uso en prompts
 * de IA o como bloque de documento en la API de Anthropic.
 *
 * Retorno: ['tipo' => 'pdf'|'texto'|'no_soportado', 'data' => string]
 *   - 'pdf'          → data = contenido binario codificado en base64
 *   - 'texto'        → data = texto plano extraído del DOCX
 *   - 'no_soportado' → data = '' (formato no reconocido o error de lectura)
 */
class CvReaderService
{
    /**
     * Lee el CV ubicado en $rutaCV y retorna su contenido normalizado.
     */
    public function leer(string $rutaCV): array
    {
        $ext = strtolower(pathinfo($rutaCV, PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            $datos = file_get_contents($rutaCV);
            if ($datos !== false) {
                return ['tipo' => 'pdf', 'data' => base64_encode($datos)];
            }
        }

        if ($ext === 'docx') {
            $zip = new \ZipArchive();
            if ($zip->open($rutaCV) === true) {
                $xml = $zip->getFromName('word/document.xml');
                $zip->close();
                if ($xml !== false) {
                    $texto = strip_tags($xml);
                    $texto = html_entity_decode($texto, ENT_QUOTES | ENT_XML1, 'UTF-8');
                    $texto = preg_replace('/\s+/', ' ', $texto);
                    $texto = trim($texto);
                    // Garantizar UTF-8 válido para que json_encode no falle
                    $texto = mb_convert_encoding($texto, 'UTF-8', 'UTF-8');
                    $texto = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $texto);
                    return ['tipo' => 'texto', 'data' => $texto];
                }
            }
        }

        return ['tipo' => 'no_soportado', 'data' => ''];
    }

    /**
     * Construye el bloque de contenido del mensaje para la API de Anthropic.
     *
     * - PDF  → array con bloque 'document' + bloque 'text' (prompt)
     * - Otro → string con el prompt (el texto del CV ya va embebido en él)
     */
    public function buildMensajeApi(array $cvContenido, string $prompt): array|string
    {
        if ($cvContenido['tipo'] === 'pdf') {
            return [
                [
                    'type'   => 'document',
                    'source' => [
                        'type'       => 'base64',
                        'media_type' => 'application/pdf',
                        'data'       => $cvContenido['data'],
                    ],
                ],
                ['type' => 'text', 'text' => $prompt],
            ];
        }

        return $prompt;
    }

    /**
     * Devuelve los headers extra necesarios según el tipo de CV.
     * Para PDF se requiere el header beta de Anthropic.
     */
    public function headersExtra(array $cvContenido): array
    {
        if ($cvContenido['tipo'] === 'pdf') {
            return ['anthropic-beta: pdfs-2024-09-25'];
        }

        return [];
    }

    /**
     * Prepara la sección de texto del CV para incrustar en el prompt.
     * Limita a $maxChars caracteres para no exceder el contexto de la API.
     */
    public function cvSeccionPrompt(array $cvContenido, int $maxChars = 4000): string
    {
        if ($cvContenido['tipo'] === 'texto' && !empty($cvContenido['data'])) {
            $texto = mb_strlen($cvContenido['data']) > $maxChars
                ? mb_substr($cvContenido['data'], 0, $maxChars) . "\n[...CV truncado por longitud...]"
                : $cvContenido['data'];
            return "CONTENIDO DEL CV:\n{$texto}";
        }

        if ($cvContenido['tipo'] === 'pdf') {
            return "CV: Adjunto en PDF (procesado junto a este mensaje).";
        }

        return "CV: No disponible o formato no legible.";
    }
}
