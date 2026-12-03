<?php require_once __DIR__ . '/../../connect.php'; ?>

<div class="flex gap-6">
    <div id="add_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Add Doctor</span>
        <form method="post" action="addUser.php" class=" flex flex-col gap-2">
            <input name="name" placeholder="Name" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="email" placeholder="Email" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="pass" placeholder="Password" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="doctor" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Add Patient</button>
        </form>
    </div>
    <div id="update_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Update Doctor</span>
        <form method="post" action="updateUser.php" class=" flex flex-col gap-2">
            <input name="id" placeholder="Id" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="name" placeholder="Name" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="email" placeholder="Email" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="pass" placeholder="Password" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="doctor" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Update Patient</button>
        </form>
    </div>
    <div id="delete_patient" class="h-fit w-74 bg-white p-6 rounded-xl">
        <span class="text-lg font-semibold mb-2">Delete Doctor</span>
        <form method="post" action="deleteUser.php" class=" flex flex-col gap-2">
            <input name="id" placeholder="Id" class="border-1 border-gray-300 rounded-lg p-1" required>
            <input name="role" value="doctor" hidden>
            <button type="submit" class="bg-[#d3f55d] p-2 rounded-lg cursor-pointer">Update Patient</button>
        </form>
    </div>
</div>