SELECT * FROM MITARBEITER_KONTO;
SELECT * FROM KONTO;
SELECT * FROM KONTO_ROLLE;  
SELECT * FROM ROLLE ORDER BY ID;
SELECT * FROM GEFAENGNIS;

INSERT INTO ROLLE (ID, NAME) VALUES (3, 'Visitor');

INSERT INTO KONTO (BENUTZERNAME, GEFAENGNISID, ROLLEID, PASSWORT) VALUES ('Admin', 1001, 1, 'server');
COMMIT;

SELECT * FROM GEFAENGNIS_INSASSE;

SELECT * FROM INSASSE ORDER BY NACHNAME;

SELECT * FROM BESUCHER;

SELECT * FROM STRAFTAT;

SELECT * FROM INSASSE_STRAFTAT;

-- 1. Größte ID ermitteln (manuell ausführen und Wert merken)
SELECT MAX(id) FROM Straftat;


-- 3. Sequence neu anlegen (START WITH = größte ID + 1, z.B. 42)
CREATE SEQUENCE straftat_seq START WITH 1015 INCREMENT BY 1;

-- 4. Trigger für Auto-Increment
CREATE OR REPLACE TRIGGER straftat_bi
BEFORE INSERT ON Straftat
FOR EACH ROW
BEGIN
  IF :NEW.id IS NULL THEN
    SELECT straftat_seq.NEXTVAL INTO :NEW.id FROM dual;
  END IF;
END;
/

DELETE FROM STRAFTAT WHERE ID = 1016;

SELECT i.Vorname || ' ' || i.Nachname AS Name, s.Beschreibung, i.ZelleID, gi.Gefaengnisid FROM Insasse i
                      INNER JOIN Insasse_Straftat si ON i.ID = si.InsasseID
                      INNER JOIN Straftat s ON si.StraftatID = s.ID
                      INNER JOIN Gefaengnis_Insasse gi ON i.ID = gi.InsasseID
                      INNER JOIN Gefaengnis g ON gi.GefaengnisID = g.ID
                      INNER JOIN KONTO k ON g.ID = k.GefaengnisID
                      WHERE gi.gefaengnisID = 1001
                      ORDER BY i.Vorname, i.Nachname;


SELECT b.Vorname || ' ' || b.Nachname AS Besucher,
             i.Vorname || ' ' || i.Nachname AS Insasse,
             bs.beziehung,
             TO_CHAR(bs.von, 'DD.MM.YYYY / HH24:MI') AS von,
             TO_CHAR(bs.bis, 'DD.MM.YYYY / HH24:MI') AS bis
        FROM Besuch bs
        INNER JOIN Besucher b ON bs.Besucherid = b.Id
        INNER JOIN Insasse i ON bs.Insasseid = i.id
        INNER JOIN gefaengnis_insasse gf ON gf.insasseid = i.id
       WHERE gf.gefaengnisid = 1001
       ORDER BY b.vorname;



-- Beispiel: gefaengnisID = 1, besucher_id = NULL (für Admin/Employee)
VAR rc REFCURSOR;

EXEC sp_besuch_termine_anzeigen(1001, NULL, :rc);

PRINT rc;

-- Beispiel: gefaengnisID = 1, besucher_id = 42 (für Besucher)
VAR rc REFCURSOR

EXEC sp_besuch_termine_anzeigen(1001, 1021, :rc)

PRINT rc


VARIABLE v_besucher_id NUMBER
EXEC :v_besucher_id := NULL;

VAR rc REFCURSOR
EXEC sp_besuch_termine_anzeigen(1001, :v_besucher_id, :rc);
PRINT rc


-- 1. Variable deklarieren
VARIABLE v_besucher_id NUMBER

-- 2. Wert setzen (NULL oder eine Zahl)
EXEC :v_besucher_id := NULL
-- oder z.B. EXEC :v_besucher_id := 1021

-- 3. OUT-Cursor deklarieren
VAR rc REFCURSOR

-- 4. Prozedur aufrufen (ohne Semikolon am Ende!)
EXEC sp_besuch_termine_anzeigen(1001, :v_besucher_id, :rc)

-- 5. Ergebnis anzeigen (ohne Semikolon)
PRINT rc


SELECT OBJECT_NAME, STATUS FROM USER_OBJECTS WHERE OBJECT_TYPE = 'PROCEDURE' AND OBJECT_NAME = 'SP_BESUCH_TERMINE_ANZEIGEN';


DESC sp_besuch_termine_anzeigen