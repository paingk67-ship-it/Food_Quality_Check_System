</main>
<footer>Rangsit University International College &middot; Food Quality Check System</footer>
<dialog id="delDlg">
  <h3>Delete this record?</h3>
  <p id="delText"></p>
  <form id="delForm" method="post" class="actions">
    <?= csrf_field() ?>
    <button class="btn solid-red" type="submit">Yes, Delete</button>
    <button class="btn gray" type="button" onclick="document.getElementById('delDlg').close()">Cancel</button>
  </form>
</dialog>
<script>
function confirmDelete(btn) {
  document.getElementById('delText').textContent = btn.dataset.text;
  document.getElementById('delForm').action = btn.dataset.action;
  document.getElementById('delDlg').showModal();
}
</script>
</body>
</html>
