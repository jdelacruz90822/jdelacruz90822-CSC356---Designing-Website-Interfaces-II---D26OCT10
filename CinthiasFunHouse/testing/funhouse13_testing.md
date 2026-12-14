# Cinthia's Fun House — Testing Strategy

## Reliability Testing
- Open Home, Instructions, Game, and Leaderboard pages.
- Check that every navigation link leads to the intended page.
- Start a game and confirm the 45-second timer counts down to zero.
- Confirm the score endpoint returns a clear success or error message.
- Confirm the database connection failure does not expose database credentials.

## Accuracy Testing
- Catch a star and verify that the score increases by 10.
- Catch a bomb and verify that the score decreases by 20 but never below zero.
- Verify missed stars increment the Misses count.
- Verify the leaderboard sorts scores from highest to lowest.
- Confirm the player name and score saved in MySQL match the completed game.

## UI Testing
- Verify the page styling loads from css/funhouse7.css.
- Check text contrast, labels, and button feedback.
- Test the layout at desktop width and a narrow/mobile width.
- Confirm the canvas fits within the page on a narrow screen.

## Screenshots to capture for the submission
1. Home page with CSS styling.
2. Instructions page.
3. Active gameplay with score and timer visible.
4. Game Over screen with final score and save message.
5. phpMyAdmin scores table with a saved record.
6. Leaderboard showing database records.
7. Narrow/mobile responsive layout.

Record the test result (Pass/Fail), date, and any issue found beside each test.
