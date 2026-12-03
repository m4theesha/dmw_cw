<?php require_once __DIR__ . '/../../connect.php'; 

$sql = "SELECT * FROM report";
$result = $conn->query($sql);
?>

<div class="overflow-x-auto">
    <table class="min-w-full divide-gray-200 rounded-lg">
        <thead class="bg-[#d3f40d]">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Patient Id</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Test Type</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Notes</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-100 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['patient_id'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['test_type'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['notes'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td class="px-6 py-4 text-center" colspan="7">No appointments found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>