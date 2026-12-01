USE tpak;
INSERT INTO employe (nom, prenom, telephone, email, mot_de_passe, admin) VALUES
('Admin', 'Admin', '0000000000', 'admin@tpak.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', TRUE),
('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Masson', 'Julie', '0733445566', 'julie.masson@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE),
('Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', '$2y$10$U8C1G3sE.F8WzpN.1D5xGuOS0sB4M9LWEUw7AmuinivwCWFksMPlK', FALSE);

INSERT INTO agence (nom) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_dispo, id_agence_arrivee, id_agence_depart, id_employe) VALUES
('2026-10-01 08:00:00', '2026-10-01 12:00:00', 4, 4, 2, 1, 2),
('2026-11-02 09:30:00', '2026-11-02 13:30:00', 4, 0, 3, 1, 3),
('2026-12-03 07:15:00', '2026-12-03 11:15:00', 4, 4, 4, 2, 4),
('2027-01-04 10:45:00', '2027-01-04 14:45:00', 4, 4, 5, 3, 5),
('2027-02-05 12:30:00', '2027-02-05 16:30:00', 4, 3, 6, 4, 5),
('2027-03-06 14:00:00', '2027-03-06 18:00:00', 4, 4, 7, 5, 5),
('2027-04-07 15:30:00', '2027-04-07 19:30:00', 4, 0, 8, 6, 8),
('2027-05-08 17:15:00', '2027-05-08 21:15:00', 4, 4, 9, 7, 9),
('2027-06-09 18:00:00', '2027-06-09 22:00:00', 4, 2, 10, 8, 10),
('2027-07-10 09:30:00', '2027-07-10 10:30:00', 4, 4, 11, 9, 11);