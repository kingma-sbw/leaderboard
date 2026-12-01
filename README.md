# Leaderboard API

A small REST API to store and read high scores for your game or app.
Every leaderboard ("board") has its own id; all requests go to

```
https://leaderboard.sbw.media/{boardId}/{Resource}
```

## 1. Get a board id

Fill in the form *"get your own board id"* on <https://leaderboard.sbw.media/>
(board name + email). The board id is sent to you by email within a few minutes.

New board ids look like `board-` + 24 hex characters, e.g. `board-3f9a0c1d2e4b5a6978c0d1e2`.
Boards created before December 2026 have ids without the prefix (e.g. `b24ec04e2284a5ea699b0a40`); they stay valid.
Always use the id exactly as you received it.

## 2. Setup

```js
const boardId  = 'b24ec04e2284a5ea699b0a40';           // your board id
const baseUrl  = `https://leaderboard.sbw.media/${boardId}`;
const boardUrl = `${baseUrl}/BoardScore`;              // all scores, write here
const topUrl   = `${baseUrl}/LastScores`;              // scores sorted by score, highest first
```

## 3. Resources

| Request | Description |
|---|---|
| `GET  /{boardId}/LastScores` | scores of the board, **sorted by score, highest first** |
| `GET  /{boardId}/BoardScore` | scores of the board in the order they were added (oldest first) |
| `GET  /{boardId}/BoardScore/{id}` | a single score |
| `POST /{boardId}/BoardScore` | add a score |
| `GET  /{boardId}/Board` | name of the board |

Only `GET`, `POST` and `OPTIONS` are allowed; scores cannot be changed or deleted (`PUT`/`DELETE` → `405`).
CORS is open (`Access-Control-Allow-Origin: *`), so the API can be called from any web page.

### Paging: only 10 entries by default

A list returns **at most 10 entries** unless you ask for more with `[offset,limit]` after the resource name:

```
GET /{boardId}/LastScores          → top 10
GET /{boardId}/LastScores[0,3]     → top 3
GET /{boardId}/BoardScore[10,10]   → entries 11–20
GET /{boardId}/BoardScore[0,1000]  → (almost) everything
```

Filtering with query parameters (e.g. `?leader_name=...`) is **not** supported; you always get the scores of your own board.

### List response

```json
{
  "partial": true,
  "first": 15615,
  "last": 13833,
  "count": 10,
  "links": [ ... ],
  "resources": [
    { "id": 15615, "board_id": "b24ec04e2284a5ea699b0a40", "leader_name": "fg", "score": 34001, "date": "2025-12-19 11:53:10" },
    ...
  ]
}
```

* `resources` – the scores
* `count` – number of entries in this response
* `partial` – `true` if there are more entries than returned (use `[offset,limit]`)
* `links` – ignore these: they do not contain the board id and do not work

## 4. Read scores

```js
async function getTopScores(limit = 10) {
    const response = await fetch(`${topUrl}[0,${limit}]`);
    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }
    const data = await response.json();
    return data.resources;      // [{ id, board_id, leader_name, score, date }, ...]
}
```

## 5. Add a score

```js
async function addScore(name, score) {
    const payload = {
        board_id: boardId,      // required, must be your board id
        leader_name: name,      // required, max. 255 characters
        score: score,           // required, integer ("17" is accepted too)
        date: new Date()        // required, see below
    };
    const response = await fetch(boardUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }
    return await response.json();   // { result: "created", id: 15642, ... }
}
```

**All four fields are required.** A request without `board_id`, `score` or `date` is rejected with `400` (`Column '...' cannot be null`).

`date` may be

* a JavaScript `Date` (`JSON.stringify` turns it into `"2026-12-01T13:30:02.000Z"`, UTC) – it is stored in Swiss local time, or
* a string `"YYYY-MM-DD HH:MM:SS"` – stored as given.

Successful response (HTTP `200`):

```json
{ "result": "created", "message": "", "id": 15642, "ETag": "15642-acb4fd08..." }
```

## 6. Errors

| Status | Body (`message`) | Cause |
|---|---|---|
| `400` | `Board not found` | unknown board id in the url |
| `400` | `Resource 'X' invalid` | unknown resource name |
| `400` | `Could nor process request, Payload missing` | body is not valid JSON |
| `400` | `... foreign key constraint fails ...` | `board_id` in the body does not exist |
| `404` | `Resource not found` | `BoardScore/{id}` does not exist on this board |
| `405` | | `PUT` / `DELETE` |
| `400` | `... Column 'date' cannot be null` | a required field is missing in the body |
| `500` | | `POST` to `LastScores` (read-only) |

## Installation (server)

```sql
create database leaderboard;
create user 'leader_user'@'%' identified by 'password';
grant all privileges on leaderboard.* to 'leader_user'@'%';
flush privileges;
use leaderboard;
```

Then execute the scripts in `db/` (tables first, then views).

Layout on the server:

```
leaderboard.sbw.media/
├── config/settings.php   settings (const SETTINGS), outside the document root
├── logs/                 log files ('location' => '../logs' in settings.php)
└── htdocs/               document root = this repository + vendor/
```

`email-notify.php` sends the board id emails and has to run as a scheduled task (e.g. every 5 minutes, PHP ≥ 8.3).
For local development `config/settings.ini` (see `config/sample_settings.ini`) is used instead of `settings.php`.
