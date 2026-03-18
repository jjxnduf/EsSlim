<?php
class CertificazioniController
{
    private function db() {
        return new MySQLi('my_mariadb', 'root', 'ciccio', 'scuola');
    }

    // GET /alunni/{id}/certificazioni
    public function indexByAlunno(Request $request, Response $response, $args) {
        $conn = $this->db();
        $alunno_id = (int)$args['id'];

        $stmt = $conn->prepare("SELECT * FROM certificazioni WHERE alunno_id = ?");
        $stmt->bind_param("i", $alunno_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

        $response->getBody()->write(json_encode($data));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // GET /certificazioni/{id}
    public function show(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];

        $stmt = $conn->prepare("SELECT * FROM certificazioni WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $cert = $result->fetch_assoc();

        if (!$cert) {
            $response->getBody()->write(json_encode(["error" => "Certificazione non trovata"]));
            return $response->withStatus(404)->withHeader("Content-Type", "application/json");
        }

        $response->getBody()->write(json_encode($cert));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // POST /alunni/{id}/certificazioni
    public function create(Request $request, Response $response, $args) {
        $conn = $this->db();
        $alunno_id = (int)$args['id'];
        $data = json_decode($request->getBody()->getContents(), true);

        $stmt = $conn->prepare("INSERT INTO certificazioni (alunno_id, nome, data) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $alunno_id, $data['nome'], $data['data']);
        $stmt->execute();

        $response->getBody()->write(json_encode(["id" => $conn->insert_id]));
        return $response->withHeader("Content-Type", "application/json")->withStatus(201);
    }

    // PUT /certificazioni/{id}
    public function update(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];
        $data = json_decode($request->getBody()->getContents(), true);

        $stmt = $conn->prepare("UPDATE certificazioni SET nome = ?, data = ? WHERE id = ?");
        $stmt->bind_param("ssi", $data['nome'], $data['data'], $id);
        $stmt->execute();

        $response->getBody()->write(json_encode(["updated" => true]));
        return $response->withHeader("Content-Type", "application/json")->withStatus(200);
    }

    // DELETE /certificazioni/{id}
    public function destroy(Request $request, Response $response, $args) {
        $conn = $this->db();
        $id = (int)$args['id'];

        $stmt = $conn->prepare("DELETE FROM certificazioni WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $response->withStatus(204);
    }
}