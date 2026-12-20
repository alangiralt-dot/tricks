<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layout</title>

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: rgb(244, 244, 244);
            color: rgb(64, 64, 64);
            font-family: "Segoe UI", "Segoe UI Emoji", Arial, sans-serif;
            font-size: 15px;
            line-height: 21px;
            margin: 0;
        }
        header {
            align-items: center;
            background-color: rgb(3, 79, 223);
            color: rgb(255, 255, 255);
            display: flex;
            height: 78px;
            left: 0;
            position: fixed;
            top: 0;
            user-select: none;
            width: 100%;
            z-index: 1001;
        }
        button.expandable {
            align-items: center;
            display: flex;
            gap: 7px;
        }
        button.expandable[aria-expanded="true"] svg {
            transform: rotate(180deg);
        }
        .header-button {
            background-color: rgba(255,255,255,0);
            border-style: none;
            border-radius: 6px;
            color: inherit;
            cursor: pointer;
            font-family: inherit;
            font-size: inherit;
            font-weight: 500;
            padding: 13px 18px;
            text-align: left;
        }
        .header-button:hover {
            background-color: rgba(255,255,255,0.08);
        }
        .brand {
            align-items: center;
            color: inherit;
            display: flex;
            padding: 0 33px;
            text-decoration: none;
        }

        .brand svg {
            display: block;
            height: 44px;
            width: auto;
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="{{ route('app') }}" aria-label="Tricks">
            <x-icons.tricks_logo/>
        </a>
        <button class="header-button expandable" type="button" aria-expanded="false">
            <span>Chapters</span>
            <x-icons.chevron_down/>
        </button>
        <button class="header-button expandable" type="button" aria-expanded="false">
            <span>Games</span>
            <x-icons.chevron_down/>
        </button>
        <button class="header-button" type="button">Puzzle</button>
    </header>
    <main></main>
    <footer></footer>
    <script>
        document.querySelectorAll('button.expandable').forEach((button) => {
            button.addEventListener('click', (e) => {
                e.currentTarget.ariaExpanded = e.currentTarget.ariaExpanded !== 'true';
            });
        });
    </script>
</body>
</html>
