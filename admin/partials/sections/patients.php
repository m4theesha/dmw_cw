<?php require_once __DIR__ . '/../../connect.php'; ?>

<div class="flex gap-6">
    <div id="total_users" class="bg-[#d3f55d] h-24 w-48 p-6 rounded-xl flex flex-col">
        <span class="text-sm">Total Users</span>
        <b class="text-lg">
            <?php
            $sql = "SELECT COUNT(*) AS total FROM users";
            $result = $conn->query($sql);

            if ($result) {
                $row = $result->fetch_assoc();
                echo $row['total'];
            }
            ?>
        </b>
    </div>
    <div id="today_signups" class="bg-white h-24 w-48 p-6 rounded-xl flex flex-col">
        <span class="text-sm">Signup's Today</span>
        <b class="text-lg">
            <?php
            $currentDate = date('Y-m-d');
            $sql = "SELECT COUNT(*) AS todays FROM users WHERE created_at = '$currentDate'";
            $result = $conn->query($sql);

            if ($result) {
                $row = $result->fetch_assoc();
                echo $row['todays'];
            }
            ?>
        </b>
    </div>
    <div id="add_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Add Patient</span>
        <form method="post" action="addUser.php" class=" flex flex-col gap-2">
            <input name="name" placeholder="Name" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="email" placeholder="Email" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="pass" placeholder="Password" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="patient" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Add Patient</button>
        </form>
    </div>
    <div id="update_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Update Patient</span>
        <form method="post" action="updateUser.php" class=" flex flex-col gap-2">
            <input name="id" placeholder="Id" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="name" placeholder="Name" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="email" placeholder="Email" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="pass" placeholder="Password" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="patient" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Update Patient</button>
        </form>
    </div>
    <div id="delete_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Delete Patient</span>
        <form method="post" action="deleteUser.php" class=" flex flex-col gap-2">
            <input name="id" placeholder="Id" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="patient" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Update Patient</button>
        </form>
    </div>
</div>

<?php $conn->close() ?>