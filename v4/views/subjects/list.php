<h1>Tantárgyak</h1>

<p><a href="index.php?page=add-subject">Új tantárgy hozzáadása</a></p>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Név</th>
        <th>Műveletek</th>
    </tr>

    <?php foreach ($subjects as $subject): ?>
        <tr>
            <td><?= $subject['id'] ?></td>
            <td><?= $subject['name'] ?></td>
            <td>
                <a href="index.php?page=edit-subject&id=
                    <?= $subject['id'] ?>">Módosítás</a> |
                <a href="index.php?page=subjects&delete-subject=
                    <?= $subject['id'] ?>"
                   onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
