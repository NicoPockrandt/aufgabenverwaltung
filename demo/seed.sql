SET NAMES utf8mb4;
USE aufgabenverwaltung;

INSERT INTO user (user_id, username, first_name, last_name, email, password, role_id) VALUES
 (1, 'ausbilder', 'Anna', 'Ausbilder', 'ausbilder@demo.de', '$2y$10$uhtSV2ypW9bNgQakk2rvQ.k3bQrNkQqTMkVCPwKgyitfwsXugYmHi', 1),
 (2, 'teilnehmer', 'Tom', 'Teilnehmer', 'teilnehmer@demo.de', '$2y$10$VZx.2UL2pThiWUG.W/hz6Oi1pwdSORaaFUUzqgEcx6S/6FOdoLFYq', 2);

INSERT INTO task_file (task_file_id, file_name, file_path) VALUES
 (1, 'Aufgabe_1_Zwei_Zahlen_addieren.pdf', 'aufgaben/aufgabe-1.pdf'),
 (2, 'Aufgabe_2_Rechner_mit_Eingabe.pdf', 'aufgaben/aufgabe-2.pdf'),
 (3, 'Aufgabe_3_Methoden_und_Wiederholung.pdf', 'aufgaben/aufgabe-3.pdf'),
 (4, 'Aufgabe_4_Taschenrechner_mit_Menue.pdf', 'aufgaben/aufgabe-4.pdf'),
 (5, 'Aufgabe_5_Palindrom_Pruefer.pdf', 'aufgaben/aufgabe-5.pdf'),
 (6, 'Aufgabe_6_Text_Binaer_Konverter.pdf', 'aufgaben/aufgabe-6.pdf');

INSERT INTO task (task_id, name, creator_user_id, task_file_id) VALUES
 (1, 'Zwei Zahlen addieren', 1, 1),
 (2, 'Rechner mit Eingabe', 1, 2),
 (3, 'Methoden und Wiederholung', 1, 3),
 (4, 'Taschenrechner mit Menü', 1, 4),
 (5, 'Palindrom Prüfer', 1, 5),
 (6, 'Text Binär Konverter', 1, 6);

INSERT INTO answer (answer_id, user_id, task_id, started_at, answer_at) VALUES
 (1, 2, 1, NOW() - INTERVAL 28 MINUTE, NOW());
INSERT INTO answer_file (answer_id, answer_file_name, answer_file_path) VALUES
 (1, 'Beispielantwort.pdf', 'antworten/beispiel.pdf');
