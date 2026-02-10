# 🧪 Mini Assessment – Symfony & Twig

Er staat al een **DDEV-omgeving** voor je klaar. Nice!
DDEV draait op Docker containers en wij hebben alvast een complete, werkende setup voor je geregeld.

De omgeving bestaat uit:

* een **MySQL database**
* een **webserver**
* **PHP 8**
* het **Symfony framework**

---

## 🚀 Getting started

Ook al staat alles klaar, je moet eerst nog even het volgende doen:

1. Ga naar de root van het project
2. Draai daar:

   ```bash
   composer install
   ```
3. Open daarna je browser en ga naar:
   👉 **[https://assessment.ddev.site](https://assessment.ddev.site)**

Als alles goed is gegaan, zie je nu de standaard Symfony startpagina 🎉

---

## 📝 De opdracht

### Basis

1. Maak een **indexpagina** met **Twig**

    * Dit mag simpele HTML en CSS zijn (houd het overzichtelijk)

2. De indexpagina moet een **lijst met producten** tonen

    * Het aantal producten mag je zelf bepalen

3. Geef de **producten als array** vanuit een **controller** door aan Twig

4. De inhoud van de producten (naam, prijs, etc.) mag je **helemaal zelf bedenken**

---

## 📚 Handige documentatie

* Symfony & Twig templates:
  [https://symfony.com/doc/current/templates.html](https://symfony.com/doc/current/templates.html)

* Twig for-loops:
  [https://twig.symfony.com/doc/3.x/tags/for.html](https://twig.symfony.com/doc/3.x/tags/for.html)

---

## ⚡ Extra uitdaging (JavaScript)

* Voeg op de indexpagina een **JavaScript functie** toe
* Deze functie moet via een **andere controller** een **nieuwe / andere productlijst** ophalen
* Denk bijvoorbeeld aan een knop: *“Laad andere producten”*

👉 Loop je tegen vage **CORS errors** aan en kom je er niet uit?
Geen stress — **dan mag je dit onderdeel overslaan** 👍

---

## ⭐ Bonuspunten

1. Zorg ervoor dat je controllers een **geldig return type** hebben

    * Het return type moet **Response** zijn
    * Let op: `JsonResponse` is ook een `Response`

2. Maak een **service** (of een andere laag) die je producten beheert

    * Bijvoorbeeld: aanmaken, ophalen, verwijderen, aanpassen
    * Dit hoeft niet “echt” gekoppeld te zijn aan een database
    * Zolang de service maar **CRUD-achtige acties** kan uitvoeren, is het goed

---

Succes! 💪
We zijn vooral benieuwd **hoe je dingen aanpakt**, niet of alles perfect is.
