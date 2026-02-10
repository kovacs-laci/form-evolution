<h1>Tantárgy módosítása</h1>

<form method="post" action="index.php?page=subjects">
    <input type="hidden" name="id" value="<?= $subject['id'] ?>">

    <label>Új név:</label><br>
    <input type="text" name="name" value="<?= $subject['name'] ?>"><br><br>

    <button type="submit" name="update-subject">Mentés</button>
    <a href="index.php?page=subjects">Mégse</a>
</form>
