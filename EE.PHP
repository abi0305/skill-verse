<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Form</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 to-indigo-200 min-h-screen flex items-center justify-center p-6">

    <form action="EX1.php" method="post" class="w-full max-w-4xl bg-white rounded-2xl shadow-xl p-8 space-y-8">

        <h1 class="text-3xl font-bold text-center text-indigo-700">
            Student Enrolled in Autobots
        </h1>

        <!-- Programme A -->
        <fieldset class="border border-indigo-200 rounded-xl p-6">
            <legend class="px-3 text-lg font-semibold text-indigo-600">Programme A</legend>

            <div class="grid md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Programme Name</label>
                    <input type="text" name="ProgrammeA"
                           class="mt-1 w-full rounded-lg !border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Standard</label>
                    <select name="std1"
                            class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select any one</option>
                        <?php
                        for($i=1;$i<=12;$i++)
                        {
                            echo "<option value=".$i.">".$i."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Boys</label>
                    <input type="number" name="boys1" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Girls</label>
                    <input type="number" name="girls1" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </fieldset>

        <!-- Programme B -->
        <fieldset class="border border-indigo-200 rounded-xl p-6">
            <legend class="px-3 text-lg font-semibold text-indigo-600">Programme B</legend>

            <div class="grid md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Programme Name</label>
                    <input type="text" name="ProgrammeB"
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Standard</label>
                    <select name="std2"
                            class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select any one</option>
                        <?php
                        for($i=1;$i<=12;$i++)
                        {
                            echo "<option value=".$i.">".$i."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Boys</label>
                    <input type="number" name="boys2" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Girls</label>
                    <input type="number" name="girls2" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </fieldset>

        <!-- Programme C -->
        <fieldset class="border border-indigo-200 rounded-xl p-6">
            <legend class="px-3 text-lg font-semibold text-indigo-600">Programme C</legend>

            <div class="grid md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Programme Name</label>
                    <input type="text" name="ProgrammeC"
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Standard</label>
                    <select name="std3"
                            class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select any one</option>
                        <?php
                        for($i=1;$i<=12;$i++)
                        {
                            echo "<option value=".$i.">".$i."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Boys</label>
                    <input type="number" name="boys3" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Girls</label>
                    <input type="number" name="girls3" required
                           class="mt-1 w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </fieldset>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit"
                    class="px-8 py-3 text-lg font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition duration-300 shadow-md">
                Submit
            </button>
        </div>

    </form>

</body>
</html>
