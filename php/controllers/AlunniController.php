<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AlunniController
{
    private function db() {
        return new MySQLi('my_mariadb', 'root', 'ciccio', 'scuola');
    }

    // GET /alunni
    public function index(Request $request, Response $response, $args) {
        $conn = $this->db();
        $result = $conn->query("SELECT * FROM alunni");
        $results = $result->fetch_all(MYSQLI_ASSOC);

        $response->getBody()->write(json_encode($results));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // GET /alunni {id}
    public function show(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];

        $stmt = $conn->prepare("SELECT * FROM alunni WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $alunno = $result->fetch_assoc();

        if (!$alunno) {
            $response->getBody()->write(json_encode(["error" => "Alunno non trovato"]));
            return $response->withStatus(404)->withHeader("Content-Type", "application/json");
        }

        $response->getBody()->write(json_encode($alunno));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // POST /alunni
    public function create(Request $request, Response $response, $args) {
        $conn = $this->db();
        $data = json_decode($request->getBody()->getContents(), true);

        $stmt = $conn->prepare("INSERT INTO alunni (nome, cognome) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['nome'], $data['cognome']);
        $stmt->execute();

        $id = $conn->insert_id;

        $response->getBody()->write(json_encode(["id" => $id]));
        return $response->withHeader("Content-Type", "application/json")->withStatus(201);
    }
    
    // PUT /alunni/{id}
    public function update(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];
        $data = json_decode($request->getBody()->getContents(), true);

        $stmt = $conn->prepare("UPDATE alunni SET nome = ?, cognome = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['nome'], $data['cognome'], $id);
        $stmt->execute();

        $response->getBody()->write(json_encode(["updated" => true]));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // DELETE /alunni/{id}
    public function destroy(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];

        $stmt = $conn->prepare("DELETE FROM alunni WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $response->withStatus(204);
    }
}