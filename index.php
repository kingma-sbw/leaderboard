<!DOCTYPE html>
<html lang="de_ch">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Board</title>
    <script type="module" src="./assets/js/leaderboard.js"></script>
    <link rel="stylesheet" href="./assets/style/main.css">
</head>

<body>
    <input type="text" id="name" placeholder="Name">
    <input type="number" id="score" placeholder="Score">
    <button id="set">Set Score</button>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Score</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <template id="score-template">
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </template>


    <details>
        <summary>set your board id</summary>
        <pre>
    const boardId = 'Your board id';
    const baseUrl = `https://<?= $_SERVER[ 'SERVER_NAME' ] ?>/${boardId}`;
</pre>
    </details>
    <details>
        <summary>get scoreboard</summary>
        <pre>
    // LastScores: sorted by score, highest first. Max. 10 entries unless you add [offset,limit]
    const scoreUrl = `${baseUrl}/LastScores[0,10]`;
    async function getBoardScore() {
        try {
            const response = await fetch(scoreUrl);
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
            const data = await response.json();
            const scores = data.resources;
            console.log(scores);
            return scores;
        } catch (error) {
            console.error('Error fetching board score:', error);
            return;
        }
    }
</pre>
    </details>
    <details>
        <summary>set score</summary>
        <pre>
    const boardUrl = `${baseUrl}/BoardScore`;
    async function setBoardScore() {
        let response;
        // all four fields are required; score must be a number, not a string
        const payload = {
            board_id: boardId,
            leader_name: "Johannes",
            score: 10000,
            date: new Date()
        };
        try {
            response = await fetch(boardUrl, {
                method: 'POST',
                body: JSON.stringify(payload),
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            if (!response.ok) {
                throw new Error('Network response was not ok ' + response.statusText);
            }
        } catch (error) {
            console.error('Error setting board score:', error);
            return;
        }
        const data = await response.json();
        getBoardScore();
    }
    </pre>
    </details>

    <details>
        <summary>full documentation</summary>
        <p>See the <a href="https://github.com/kingma-sbw/leaderboard#readme">README</a>
            for all resources, paging with <code>[offset,limit]</code> and error codes.</p>
    </details>

    <details>
        <summary>get your own board id</summary>
        <style lang="css">
            form {
                display: flex;
                flex-direction: column;
                width: 200px;
            }

            input {
                margin-bottom: 10px;
                padding: 5px;
            }

            button {
                padding: 5px;
                background-color: #007BFF;
                color: white;
                border: none;
                cursor: pointer;
            }

            button:hover {
                background-color: #0056b3;
            }
        </style>
        <form action="board-request.php" method="post">
            <input type="text" name="board_name" placeholder="Boardname" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Get Board ID</button>
        </form>

    </details>
</body>

</html>