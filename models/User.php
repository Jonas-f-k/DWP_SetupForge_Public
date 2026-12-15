<?php
class User
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($username, $email, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)';
        $query = $this->db->prepare($sql);
        $query->execute([$username, $email, $hash]);
        return $this->db->lastInsertId();
    }

    public function login($email, $password)
    {
        $sql = 'SELECT * FROM users WHERE email = ?';
        $query = $this->db->prepare($sql);
        $query->execute([$email]);
        $user = $query->fetch();

        if (!$user) {
            return false;
        }
        if ($user['is_banned']) {
            return false;
        }
        if (password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }

    public function find($id)
    {
        $sql = 'SELECT * FROM users WHERE user_id = ?';
        $query = $this->db->prepare($sql);
        $query->execute([$id]);
        $result = $query->fetch();
        return $result;
    }

    public function all()
    {
        $sql = 'SELECT * FROM users ORDER BY user_id DESC';
        $query = $this->db->query($sql);
        $result = $query->fetchAll();
        return $result;
    }

    public function countUsers($search = '')
    {
        $sql = 'SELECT COUNT(*) FROM users';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE username LIKE ? OR email LIKE ?';
            $params = ['%' . $search . '%', '%' . $search . '%'];
        }
        $query = $this->db->prepare($sql);
        $query->execute($params);
        return (int) $query->fetchColumn();
    }

    public function adminPage($search, $limit, $offset)
    {
        $sql = 'SELECT u.user_id, u.username, u.email, u.role, u.is_banned, u.created_at,'
             . ' (SELECT COUNT(*) FROM posts p WHERE p.user_id = u.user_id) AS post_count,'
             . ' (SELECT COUNT(*) FROM comments c WHERE c.user_id = u.user_id) AS comment_count,'
             . ' (SELECT COUNT(*) FROM likes l WHERE l.user_id = u.user_id) AS like_count'
             . ' FROM users u';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE u.username LIKE ? OR u.email LIKE ?';
            $params = ['%' . $search . '%', '%' . $search . '%'];
        }
        $sql .= ' ORDER BY u.user_id DESC LIMIT ? OFFSET ?';
        $query = $this->db->prepare($sql);
        $n = 1;
        foreach ($params as $param) {
            $query->bindValue($n++, $param);
        }
        $query->bindValue($n++, (int) $limit, PDO::PARAM_INT);
        $query->bindValue($n, (int) $offset, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll();
    }

    public function clearContent($id)
    {
        // Keep the account, but remove every post, comment and like by this user.
        // Foreign keys cascade post likes, comments and post_history on deleted posts.
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare('DELETE FROM likes WHERE user_id = ?');
            $query->execute([$id]);
            $query = $this->db->prepare('DELETE FROM comments WHERE user_id = ?');
            $query->execute([$id]);
            $query = $this->db->prepare('DELETE FROM posts WHERE user_id = ?');
            $query->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update($id, $username, $email, $bio, $password)
    {
        if ($password === '') {
            $sql = 'UPDATE users SET username = ?, email = ?, bio = ? WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$username, $email, $bio, $id]);
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = 'UPDATE users SET username = ?, email = ?, bio = ?, password_hash = ? WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$username, $email, $bio, $hash, $id]);
        }
    }

    public function access($id, $role, $banned)
    {
        $sql = 'UPDATE users SET role = ?, is_banned = ? WHERE user_id = ?';
        $query = $this->db->prepare($sql);
        $query->execute([$role, $banned, $id]);
    }

    public function delete($id)
    {
        $this->db->beginTransaction();
        try {
            $sql = 'DELETE FROM likes WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$id]);
            $sql = 'DELETE FROM comments WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$id]);
            $sql = 'DELETE FROM posts WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$id]);
            $sql = 'DELETE FROM users WHERE user_id = ?';
            $query = $this->db->prepare($sql);
            $query->execute([$id]);
            $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
