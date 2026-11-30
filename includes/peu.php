</main>

<!-- dialeg de confirmacio, l'obre js/confirmar.js -->
<dialog id="dialegConfirmar" class="dialeg" aria-labelledby="textConfirmar">
    <form method="dialog">
        <p id="textConfirmar"></p>
        <div class="d-flex justify-content-end gap-2">
            <button value="no" class="btn btn-outline-secondary" autofocus>Cancel·lar</button>
            <button value="si" class="btn btn-danger" id="botoConfirmar"></button>
        </div>
    </form>
</dialog>

<!-- js de bootstrap (fa funcionar el menu del mobil) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/confirmar.js"></script>
<script src="js/formularis.js"></script>
</body>
</html>
