<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calories and Macros Calculator</title>
    <link rel="icon" type="image/svg+xml" href='data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="%232563eb"/><path d="M18 26h6v12h-6zM40 26h6v12h-6zM24 29h16v6H24zM12 22h6v20h-6zM46 22h6v20h-6z" fill="white"/></svg>'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkR4j8CGY6z6A+g5pLTvRWvHPPJYxEX0RkKQ==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --bg: #f5f7fb;
            --panel-strong: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --accent: #2563eb;
            --border: #dbe3ef;
            --soft: #eff4fb;
            --shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        .page {
            max-width: 980px;
        }

        .card {
            background: var(--panel-strong);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 16px;
        }

        h1 {
            margin: 0 0 4px;
            font-size: clamp(1.4rem, 2.4vw, 1.9rem);
            line-height: 1.08;
            font-weight: 700;
            letter-spacing: -0.04em;
        }

        .intro {
            margin: 0 0 14px;
            color: var(--muted);
            font-size: 0.82rem;
            line-height: 1.5;
            font-weight: 400;
        }

        .section {
            background: var(--panel-strong);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px;
            height: 100%;
        }

        h2 {
            margin: 0 0 10px;
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.015em;
            text-transform: uppercase;
        }

        .field {
            margin-bottom: 10px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 0.74rem;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            color: var(--muted);
        }

        input[type="number"],
        input[type="text"],
        .compact-select {
            width: 100%;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            font-size: 0.86rem;
            font-family: inherit;
            font-weight: 500;
            outline: none;
        }

        input[type="number"]:focus,
        input[type="text"]:focus,
        .compact-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .compact-select {
            --bs-form-select-bg-img: none;
            appearance: none;
            background-image: linear-gradient(45deg, transparent 50%, var(--muted) 50%), linear-gradient(135deg, var(--muted) 50%, transparent 50%);
            background-position: calc(100% - 16px) calc(50% - 1px), calc(100% - 11px) calc(50% - 1px);
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
            padding-right: 28px;
        }

        .goal-button {
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 0.84rem;
            font-weight: 600;
            font-family: inherit;
            letter-spacing: -0.01em;
            cursor: pointer;
            transition: 0.2s ease;
            width: 100%;
        }

        .goal-button:hover {
            transform: translateY(-1px);
            border-color: var(--accent);
        }

        .goal-button.active {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
            box-shadow: none;
        }

        .helper {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.72rem;
            line-height: 1.45;
        }

        .result-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .result-box strong {
            display: block;
            font-size: 0.79rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }

        .result-box span {
            color: var(--muted);
            font-size: 0.68rem;
            line-height: 1.35;
        }

        .result-value {
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            white-space: nowrap;
            text-align: right;
        }

        .result-value small {
            display: block;
            margin-top: 2px;
            font-size: 0.66rem;
            font-weight: 500;
            color: var(--muted);
            letter-spacing: 0;
        }

        .goal-note {
            margin: 0;
            padding: 8px 10px;
            border-radius: 8px;
            background: #eef4ff;
            color: #1e40af;
            border: 1px solid #cfe0ff;
            font-size: 0.72rem;
            line-height: 1.45;
            font-weight: 500;
        }

        .section-title-icon {
            color: var(--accent);
            margin-right: 6px;
        }

        .heading-icon {
            color: var(--accent);
            margin-right: 8px;
        }

        .result-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: var(--accent);
            border: 1px solid var(--border);
            margin-right: 8px;
            flex-shrink: 0;
            font-size: 0.76rem;
        }

        .result-label {
            display: flex;
            align-items: center;
        }

        .compact-row {
            row-gap: 12px;
        }

        @media (max-width: 760px) {
            .card {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <main class="page container py-4">
        <section class="card">
            <h1><i class="fa-solid fa-calculator heading-icon"></i>Calories and macros calculator</h1>
            <p class="intro">Enter your bodyweight, choose your goal, and adjust the protein and fat formulas if you want different macro targets.</p>

            <div class="row compact-row">
                <div class="col-lg-7">
                    <div class="section">
                    <h2><i class="fa-solid fa-weight-scale section-title-icon"></i>Enter your bodyweight (KG)</h2>

                    <div class="field">
                        <label for="bodyweight">Bodyweight</label>
                        <input type="text" id="bodyweight" inputmode="decimal" value="0" placeholder="Enter your bodyweight in KG" autocomplete="off">
                    </div>

                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="field">
                                <label for="trainingDays">Training days per week</label>
                                <input type="number" id="trainingDays" min="0" max="7" step="1" value="5">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="field">
                                <label for="workoutIntensity">Workout intensity</label>
                                <select id="workoutIntensity" class="compact-select">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label>What is your goal?</label>
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <button type="button" class="goal-button active" data-goal="maintenance"><i class="fa-solid fa-scale-balanced me-2"></i>Maintenance</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="goal-button" data-goal="fat-loss"><i class="fa-solid fa-fire me-2"></i>Fat loss</button>
                            </div>
                            <div class="col-sm-4">
                                <button type="button" class="goal-button" data-goal="lean-bulk"><i class="fa-solid fa-dumbbell me-2"></i>Lean bulk</button>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Macro multipliers</label>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label for="proteinMultiplier">Protein x bodyweight</label>
                                <input type="number" id="proteinMultiplier" min="0" step="0.01" value="2">
                            </div>
                            <div class="col-sm-6">
                                <label for="fatMultiplier">Fat x bodyweight</label>
                                <input type="number" id="fatMultiplier" min="0" step="0.01" value="1">
                            </div>
                        </div>
                        <p class="helper">Default values are protein = bodyweight x 2 and fat = bodyweight x 1. You can change them anytime.</p>
                    </div>
                </div>
                </div>

                <div class="col-lg-5">
                    <div class="section">
                    <h2><i class="fa-solid fa-chart-simple section-title-icon"></i>Your calculation</h2>
                    <p class="goal-note" id="goalNote"></p>

                    <div class="d-grid gap-2">
                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-bolt"></i></div>
                                <div>
                                <strong>Maintenance calories</strong>
                                <span id="maintenanceFormula">Bodyweight x 34</span>
                                </div>
                            </div>
                            <div class="result-value" id="maintenanceCalories">0 kcal</div>
                        </div>

                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-bullseye"></i></div>
                                <div>
                                <strong>Target calories</strong>
                                <span id="targetCaloriesFormula">Goal-based calories</span>
                                </div>
                            </div>
                            <div class="result-value" id="targetCalories">0 kcal</div>
                        </div>

                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-drumstick-bite"></i></div>
                                <div>
                                <strong>Protein</strong>
                                <span id="proteinFormula">Bodyweight x 2</span>
                                </div>
                            </div>
                            <div class="result-value">
                                <div id="proteinResult">0 g</div>
                                <small id="proteinCalories">0 kcal</small>
                            </div>
                        </div>

                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-wheat-awn"></i></div>
                                <div>
                                <strong>Carbs</strong>
                                <span>Remaining calories / 4</span>
                                </div>
                            </div>
                            <div class="result-value">
                                <div id="carbsResult">0 g</div>
                                <small id="carbsCalories">0 kcal</small>
                            </div>
                        </div>

                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-droplet"></i></div>
                                <div>
                                <strong>Fat</strong>
                                <span id="fatFormula">Bodyweight x 1</span>
                                </div>
                            </div>
                            <div class="result-value">
                                <div id="fatResult">0 g</div>
                                <small id="fatCalories">0 kcal</small>
                            </div>
                        </div>

                        <div class="result-box">
                            <div class="result-label">
                                <div class="result-icon"><i class="fa-solid fa-chart-pie"></i></div>
                                <div>
                                <strong>Total calories from macros</strong>
                                <span>Protein x 4 + Carbs x 4 + Fat x 9</span>
                                </div>
                            </div>
                            <div class="result-value" id="macroCalories">0 kcal</div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        const bodyweightInput = document.getElementById("bodyweight");
        const trainingDaysInput = document.getElementById("trainingDays");
        const workoutIntensityInput = document.getElementById("workoutIntensity");
        const proteinMultiplierInput = document.getElementById("proteinMultiplier");
        const fatMultiplierInput = document.getElementById("fatMultiplier");
        const goalButtons = document.querySelectorAll(".goal-button");

        const maintenanceCaloriesEl = document.getElementById("maintenanceCalories");
        const maintenanceFormulaEl = document.getElementById("maintenanceFormula");
        const targetCaloriesEl = document.getElementById("targetCalories");
        const proteinResultEl = document.getElementById("proteinResult");
        const proteinCaloriesEl = document.getElementById("proteinCalories");
        const carbsResultEl = document.getElementById("carbsResult");
        const carbsCaloriesEl = document.getElementById("carbsCalories");
        const fatResultEl = document.getElementById("fatResult");
        const fatCaloriesEl = document.getElementById("fatCalories");
        const macroCaloriesEl = document.getElementById("macroCalories");
        const goalNoteEl = document.getElementById("goalNote");
        const targetCaloriesFormulaEl = document.getElementById("targetCaloriesFormula");
        const proteinFormulaEl = document.getElementById("proteinFormula");
        const fatFormulaEl = document.getElementById("fatFormula");

        let selectedGoal = "maintenance";

        function formatNumber(value) {
            return Number.isFinite(value) ? value.toFixed(2).replace(/\.?0+$/, "") : "0";
        }

        function sanitizeDecimalInput(value) {
            let sanitizedValue = value.replace(/[^0-9.]/g, "");
            const parts = sanitizedValue.split(".");

            if (parts.length > 2) {
                sanitizedValue = `${parts[0]}.${parts.slice(1).join("")}`;
            }

            const [wholePart, decimalPart] = sanitizedValue.split(".");

            if (decimalPart !== undefined) {
                return `${wholePart}.${decimalPart.slice(0, 2)}`;
            }

            return sanitizedValue;
        }

        function getMaintenanceMultiplier(trainingDays, intensity) {
            const safeIntensity = ["low", "medium", "high"].includes(intensity) ? intensity : "medium";
            const safeTrainingDays = Math.min(Math.max(trainingDays, 0), 7);

            if (safeTrainingDays <= 1) {
                return { low: 29, medium: 30, high: 31 }[safeIntensity];
            }

            if (safeTrainingDays <= 3) {
                return { low: 31, medium: 32, high: 33 }[safeIntensity];
            }

            if (safeTrainingDays <= 5) {
                return { low: 33, medium: 34, high: 35 }[safeIntensity];
            }

            return { low: 35, medium: 36, high: 37 }[safeIntensity];
        }

        function calculateMacros() {
            const bodyweight = parseFloat(bodyweightInput.value) || 0;
            const trainingDays = Math.min(Math.max(parseInt(trainingDaysInput.value, 10) || 0, 0), 7);
            const intensity = workoutIntensityInput.value;
            const proteinMultiplier = parseFloat(proteinMultiplierInput.value) || 0;
            const fatMultiplier = parseFloat(fatMultiplierInput.value) || 0;

            const maintenanceMultiplier = getMaintenanceMultiplier(trainingDays, intensity);
            const maintenanceCalories = bodyweight * maintenanceMultiplier;
            let targetCalories = maintenanceCalories;

            if (selectedGoal === "fat-loss") {
                targetCalories = maintenanceCalories - 400;
            } else if (selectedGoal === "lean-bulk") {
                targetCalories = maintenanceCalories + 300;
            }

            const protein = bodyweight * proteinMultiplier;
            const fat = bodyweight * fatMultiplier;
            const caloriesFromProtein = protein * 4;
            const caloriesFromFat = fat * 9;
            const carbCalories = Math.max(targetCalories - caloriesFromProtein - caloriesFromFat, 0);
            const carbs = carbCalories / 4;
            const totalMacroCalories = (protein * 4) + (carbs * 4) + (fat * 9);

            trainingDaysInput.value = trainingDays;
            maintenanceCaloriesEl.textContent = `${formatNumber(maintenanceCalories)} kcal`;
            maintenanceFormulaEl.textContent = `Bodyweight x ${formatNumber(maintenanceMultiplier)}`;
            targetCaloriesEl.textContent = `${formatNumber(Math.max(targetCalories, 0))} kcal`;
            proteinResultEl.textContent = `${formatNumber(protein)} g`;
            proteinCaloriesEl.textContent = `${formatNumber(caloriesFromProtein)} kcal`;
            carbsResultEl.textContent = `${formatNumber(carbs)} g`;
            carbsCaloriesEl.textContent = `${formatNumber(carbs * 4)} kcal`;
            fatResultEl.textContent = `${formatNumber(fat)} g`;
            fatCaloriesEl.textContent = `${formatNumber(caloriesFromFat)} kcal`;
            macroCaloriesEl.textContent = `${formatNumber(totalMacroCalories)} kcal`;

            proteinFormulaEl.textContent = `Bodyweight x ${formatNumber(proteinMultiplier)}`;
            fatFormulaEl.textContent = `Bodyweight x ${formatNumber(fatMultiplier)}`;

            if (selectedGoal === "maintenance") {
                goalNoteEl.textContent = "Maintenance selected. Target calories are the same as your maintenance calories.";
                targetCaloriesFormulaEl.textContent = "Maintenance calories";
            } else if (selectedGoal === "fat-loss") {
                goalNoteEl.textContent = "Fat loss selected. Target calories are set to maintenance minus 400 kcal.";
                targetCaloriesFormulaEl.textContent = "Maintenance calories - 400";
            } else {
                goalNoteEl.textContent = "Lean bulk selected. Target calories are set to maintenance plus 300 kcal.";
                targetCaloriesFormulaEl.textContent = "Maintenance calories + 300";
            }
        }

        goalButtons.forEach((button) => {
            button.addEventListener("click", () => {
                selectedGoal = button.dataset.goal;

                goalButtons.forEach((item) => item.classList.remove("active"));
                button.classList.add("active");

                calculateMacros();
            });
        });

        bodyweightInput.addEventListener("input", () => {
            bodyweightInput.value = sanitizeDecimalInput(bodyweightInput.value);
            calculateMacros();
        });

        [proteinMultiplierInput, fatMultiplierInput].forEach((input) => {
            input.addEventListener("input", calculateMacros);
        });

        trainingDaysInput.addEventListener("input", calculateMacros);
        workoutIntensityInput.addEventListener("change", calculateMacros);

        calculateMacros();
    </script>
</body>
</html>
