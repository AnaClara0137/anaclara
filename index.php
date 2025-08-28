<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Adicionar projeto</h5>
          </div>
          <div class="card-body">
            <form>
              <div class="mb-3">
            <label for="titulo" class="form-label">titulo do projeto</label>
            <input type="text" class="form-control" id="titulo" placeholder="noticias">
              </div>

              <div class="mb-3">
                <label for="descricao" class="form-label">descricao</label>
                <textarea class="form-control" id="descricao" rows="4" placeholder="O projeto é..."></textarea>
              </div>

              <div class="mb-3">
                <label for="imagem" class="form-label">imagem</label>
                <input type="url" class="form-control" id="imagem" placeholder="png ou jpg">

              </div>

              <div class="mb-3">
                <label for="link" class="form-label">link do projeto</label>
                <input type="url" class="form-control" id="link" placeholder="">
              </div>

              <button type="submit" class="btn btn-success">add projeto</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
