<?php
require_once 'app/core/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    /**
     * Busca un usuario por su correo electrónico.
     */
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un usuario por su ID.
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crea un nuevo usuario en la base de datos.
     */
    public function createUser($data)
    {
        $stmt = $this->db->prepare(
     "INSERT INTO users (first_name, last_name, email, password, status)
     VALUES (:first_name, :last_name, :email, :password, 1)"
        );
        return $stmt->execute([
            ':first_name' => $data['first_name'],
            ':last_name'  => $data['last_name'],
            ':email'      => $data['email'],
            ':password'   => $data['password']
        ]);
    }

    /**
     * Actualiza el perfil de un usuario.
     * Solo actualiza la contraseña si se proporciona un valor no nulo.
     * Solo actualiza la foto si se proporciona un valor no nulo.
     */
    public function updateProfile($id, $data)
    {
        $fields = "first_name = :first_name, last_name = :last_name";
        $params = [
            ':id'         => $id,
            ':first_name' => $data['first_name'],
            ':last_name'  => $data['last_name']
        ];

        if (!empty($data['password'])) {
            $fields .= ", password = :password";
            $params[':password'] = $data['password'];
        }

        if (!empty($data['profile_photo'])) {
            $fields .= ", profile_photo = :profile_photo";
            $params[':profile_photo'] = $data['profile_photo'];
        }

        $stmt = $this->db->prepare("UPDATE users SET {$fields} WHERE id_user = :id");
        return $stmt->execute($params);
    }
}
