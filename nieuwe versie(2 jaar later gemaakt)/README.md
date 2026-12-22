# Game Centrum

Reviewsite voor games, gebouwd met PHP en MySQL. Dit is de verbeterde versie van de site in de bovenliggende map. Beide versies gebruiken dezelfde database.

## Starten

Nodig: PHP 8.1 of hoger met `pdo_mysql` en `mbstring`, en een draaiende MySQL-server.

1. Maak een database `gamereview` en importeer `../gamereview.sql`.
2. Controleer de databasegegevens in `includes/config.php`.
3. Start de site vanuit deze map:

   ```
   php -S localhost:8001
   ```

4. Open http://localhost:8001.

## Beheerder

Nieuwe accounts zijn altijd gewone leden. Het adminaccount uit `gamereview.sql` heeft geen bruikbaar wachtwoord. Stel er een in via de terminal:

```
php tools/wachtwoord.php game@admin.nl "kies een wachtwoord"
```

## Indeling

| Map of bestand | Inhoud |
|---|---|
| `*.php` | De pagina's |
| `beheer.php`, `beheer-game.php` | Beheer van games, reviews en berichten |
| `includes/` | Gedeelde code: database, beveiliging, kop en voet |
| `assets/` | CSS, JavaScript, lettertype en iconen |
| `img/` | Afbeeldingen van games; uploads komen in `img/uploads/` |

Het lettertype Rubik valt onder de SIL Open Font License.
