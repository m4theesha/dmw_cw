<?php require_once __DIR__ . '/../../connect.php'; 

$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);
?>

<div class="overflow-x-auto">
    <table class="min-w-full divide-gray-200 rounded-lg">
        <thead class="bg-[#d3f40d]">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Doctor</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Created At</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Appointment Date</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Time</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Reason</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-white uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-gray-100 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['ID'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['doctor_name'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['created_at'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['appointment_date'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['appointment_time'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['reason'] ?></td>
                        <td class="px-6 py-4 whitespace-nowrap"><?= $row['status'] ?></td>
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