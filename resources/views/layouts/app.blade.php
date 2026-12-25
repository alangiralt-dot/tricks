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
            padding-right: 16px;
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
        button.expandable[aria-expanded="true"] svg.chevron {
            transform: rotate(180deg);
        }
        .header-button {
            background-color: rgba(255,255,255,0);
            border-style: none;
            border-radius: 6px;
            color: inherit;
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
            font-weight: 500;
            padding: 13px 18px;
            text-align: left;
        }
        .header-button:hover {
            background-color: rgba(255,255,255,0.08);
        }
        .brand {
            color: inherit;
            padding: 0 33px;
            text-decoration: none;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-panel {
            background-color: rgb(255, 255, 255);
            border-radius: 8px;
            box-shadow: rgba(0, 0, 0, 0.06) 4px 13px 18px 0px;
            color: rgb(49, 49, 67);
            max-height: calc(100vh - 80px);
            min-width: 210px;
            outline: rgba(146, 146, 146, 0.18) solid 1px;
            overflow-y: auto;
            padding: 6px;
            position: absolute;
            top: calc(100% + 6px);
            z-index: 1002;
        }
        .left-aligned {
            left: 0;
        }
        .right-aligned {
            right: 0;
        }
        .dropdown-item {
            border-radius: 4px;
            color: inherit;
            display: block;
            text-decoration: none;
            padding: 10px 20px;
            white-space: nowrap;
        }

        .dropdown-item:hover {
            background-color: rgba(165, 176, 192, 0.16);
        }
        .header-nav {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }
        .block-icon {
            display: block;
        }
        .profile-button {
            padding: 8px;
        }
        .icon-and-text {
            align-items: center;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="{{ route('app') }}" aria-label="Tricks">
            <x-icons.tricks_logo class="block-icon" height="43"/>
        </a>
        <nav class="header-nav">
            <div class="dropdown">
                <button class="header-button expandable" type="button" aria-expanded="false">
                    <span>Chapters</span>
                    <x-icons.chevron_down class="chevron" height="8"/>
                </button>
                <div class="dropdown-panel left-aligned" role="menu" hidden>
                    <a class="dropdown-item" role="menuitem" href="#">Fork</a>
                    <a class="dropdown-item" role="menuitem" href="#">Discovered Attack</a>
                    <a class="dropdown-item" role="menuitem" href="#">Pin</a>
                    <a class="dropdown-item" role="menuitem" href="#">Skewer</a>
                    <a class="dropdown-item" role="menuitem" href="#">Deflection</a>
                    <a class="dropdown-item" role="menuitem" href="#">Trapped Piece</a>
                    <a class="dropdown-item" role="menuitem" href="#">Removing the Guard</a>
                    <a class="dropdown-item" role="menuitem" href="#">Opening and Closing Lines</a>
                    <a class="dropdown-item" role="menuitem" href="#">Back-Rank Mate</a>
                    <a class="dropdown-item" role="menuitem" href="#">Pawn Promotion</a>
                    <a class="dropdown-item" role="menuitem" href="#">In-Between Moves</a>
                    <a class="dropdown-item" role="menuitem" href="#">Defensive Tactics</a>
                    <a class="dropdown-item" role="menuitem" href="#">Combinations</a>
                </div>
            </div>

            <div class="dropdown">
                <button class="header-button expandable" type="button" aria-expanded="false">
                    <span>Games</span>
                    <x-icons.chevron_down class="chevron" height="8"/>
                </button>
                <div class="dropdown-panel left-aligned" role="menu" hidden>
                    <a class="dropdown-item" role="menuitem" href="#">Keitlinghaus - Kummerow · Recklinghausen 1997</a>
                    <a class="dropdown-item" role="menuitem" href="#">Shirov - Salov · Wijk aan Zee 1998</a>
                    <a class="dropdown-item" role="menuitem" href="#">Peng Zhaoqin - Krasenkow · Wijk aan Zee 2002</a>
                    <a class="dropdown-item" role="menuitem" href="#">S. Movsesian - B. Lalić · Olympiad, Elista 1998</a>
                </div>
            </div>

            <button class="header-button" type="button">Puzzle</button>
        </nav>
        
        <div class="dropdown">
            <button class="header-button expandable profile-button" type="button" aria-expanded="false" aria-label="Profile">
                <x-icons.profile class="block-icon" height="35"/>
                <x-icons.chevron_down class="chevron" height="8"/>
            </button>
            <div class="dropdown-panel right-aligned" role="menu" hidden>
                <a class="dropdown-item icon-and-text" role="menuitem" href="#">
                    <x-icons.settings width="20" height="20"/>
                    <span>Settings</span>
                </a>
                <a class="dropdown-item icon-and-text" role="menuitem" href="#">
                    <x-icons.dark_mode width="20" height="20"/>
                    <span>Dark mode</span>
                </a>
                <a class="dropdown-item icon-and-text" role="menuitem" href="#">
                    <x-icons.logout width="20" height="20"/>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </header>
    <main></main>
    <footer></footer>
    <script>
        {
            const dropdowns = document.querySelectorAll('.dropdown');

            const closeAllDropdowns = () => {
                dropdowns.forEach((dropdown) => {
                    dropdown.querySelector('button.expandable').ariaExpanded = 'false';
                    dropdown.querySelector('.dropdown-panel').hidden = true;
                });
            }

            document.addEventListener('click', (e) => {
                const button = e.target.closest('button.expandable');
                const panel = button?.closest('.dropdown')?.querySelector('.dropdown-panel');
                const shouldShow = panel ? panel.hidden : false;
                closeAllDropdowns();
                if (shouldShow) {
                    button.ariaExpanded = 'true';
                    panel.hidden = false;
                }
            }); 
        }
    </script>
</body>
</html>
