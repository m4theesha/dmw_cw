<?php require_once __DIR__ . '/../../connect.php'; ?>

<div id="first_col">
    <div class="flex gap-6">
        <div id="active_appointments" class="bg-[#d3f55d] h-24 w-48 p-6 rounded-xl flex flex-col">
            <span class="text-sm">Active Appointments</span>
            <b class="text-lg">
                <?php
                $sql = "SELECT COUNT(*) AS total FROM appointments WHERE status = 'active'";
                $result = $conn->query($sql);

                if ($result) {
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                }
                ?>
            </b>
        </div>
        <div id="total_appointments" class="bg-white h-24 w-48 p-6 rounded-xl flex flex-col">
            <span class="text-sm">Due Today</span>
            <b class="text-lg">
                <?php
                $currentDate = date('Y-m-d');
                $sql = "SELECT COUNT(*) AS total FROM appointments WHERE created_at = '$currentDate'";
                $result = $conn->query($sql);

                if ($result) {
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                }
                ?>
            </b>
        </div>
        <div id="total_patients" class="bg-white h-24 w-48 p-6 rounded-xl flex flex-col">
            <span class="text-sm">Total Patients</span>
            <b class="text-lg">
                <?php
                $currentDate = date('Y-m-d');
                $sql = "SELECT COUNT(*) AS patients FROM users WHERE role = 'patient'";
                $result = $conn->query($sql);

                if ($result) {
                    $row = $result->fetch_assoc();
                    echo $row['patients'];
                }
                ?>
            </b>
        </div>
    </div>
</div>
<div id="second_col" class="flex pt-6 gap-6">
    <div id="total_doctors" class="bg-white h-32 w-102 p-6 rounded-xl flex flex-col">
        <span class="text-lg font-semibold">Total Doctors</span>
        <b class="text-2xl">
            <?php
            $sql = "SELECT COUNT(*) AS doctors FROM users WHERE role = 'doctor'";
            $result = $conn->query($sql);

            if ($result) {
                $row = $result->fetch_assoc();
                echo $row['doctors'];
            }
            ?>
        </b>
    </div>

    <div class="bg-white h-full w-48 p-6 rounded-xl flex flex-col">
    </div>
</div>

<?php $conn->close() ?>