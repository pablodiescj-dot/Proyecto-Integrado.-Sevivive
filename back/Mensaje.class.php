<?php
class Mensaje {
    private $pdo;
    private $usuarioId;

    public function __construct(PDO $pdo, int $usuarioId) {
        $this->pdo = $pdo;
        $this->usuarioId = $usuarioId;
    }

    // Devuelve todos los contactos
    public function getContactos(): array {
        $sql = "SELECT id, first_name, surname FROM ofertantes WHERE id != :id
                UNION
                SELECT id, first_name, surname FROM demandantes WHERE id != :id
                ORDER BY first_name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $this->usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Conversación con un contacto
    public function getConversacion(int $contactoId): array {
        $sql = "SELECT * FROM mensajes
                WHERE (remitente_id = :usuario AND destinatario_id = :contacto)
                   OR (remitente_id = :contacto AND destinatario_id = :usuario)
                ORDER BY fecha ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':usuario' => $this->usuarioId,
            ':contacto' => $contactoId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Enviar mensaje
    public function enviar(int $contactoId, string $contenido, string $asunto = 'Sin asunto'): bool {
        $sql = "INSERT INTO mensajes (remitente_id, destinatario_id, asunto, mensaje, fecha)
                VALUES (:emisor, :receptor, :asunto, :mensaje, NOW())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':emisor' => $this->usuarioId,
            ':receptor' => $contactoId,
            ':asunto' => $asunto,
            ':mensaje' => $contenido
        ]);
    }
}
