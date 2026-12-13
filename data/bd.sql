CREATE TABLE Jeux(
                     id_jeux INTEGER PRIMARY KEY AUTOINCREMENT,
                     nom_jeux VARCHAR(256) NOT NULL,
                     description_jeux VARCHAR(256),
                     configuration_minimal VARCHAR(256),
                     configuration_requise VARCHAR(256),
                     logo VARCHAR(256) NOT NULL,
                     nb_vues INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE Role(
   id_role INT,
   role VARCHAR(256) NOT NULL,
   PRIMARY KEY(id_role),
   UNIQUE(role)
);

CREATE TABLE Discussion(
   id_discussion INTEGER PRIMARY KEY AUTOINCREMENT,
    id_createur INTEGER not null ,
   titre VARCHAR(256),
   id_jeux INTEGER NOT NULL,
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux),
    FOREIGN KEY(id_createur) REFERENCES Utilisateur(id_utilisateur)
);

CREATE TABLE Genre(
   id_genre INTEGER PRIMARY KEY AUTOINCREMENT,
   Genre VARCHAR(256) NOT NULL,
   PRIMARY KEY(id_genre),
   UNIQUE(Genre)
);

CREATE TABLE Studio(
   id_studio INT,
   nom_studio VARCHAR(256),
   nb_abonne INT,
   logo_studio VARCHAR(256),
   description_studio TEXT,--pour text plus long mais c pas vraiment important
   PRIMARY KEY(id_studio)
);

CREATE TABLE Extension(
   id_extension INT,
   nom_extension VARCHAR(256) NOT NULL,
   description_extension VARCHAR(256),
   configuration_minimal VARCHAR(256),
   configuration_requise VARCHAR(256),
   id_studio INT NOT NULL,
   id_jeux INT NOT NULL,
   PRIMARY KEY(id_extension),
   FOREIGN KEY(id_studio) REFERENCES Studio(id_studio),
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux)
);
CREATE TABLE Demande(
                        id_demande INTEGER PRIMARY KEY AUTOINCREMENT,
                        type_demande VARCHAR(256) NOT NULL,
                        statut VARCHAR(256) NOT NULL,
                        date_demande DATE NOT NULL,
                        description_demande VARCHAR(256),
                        nom_jeux_propose VARCHAR(256),
                        description_jeux_propose VARCHAR(256),
                        configuration_minimal_propose VARCHAR(256),
                        configuration_requise_propose VARCHAR(256),
                        id_utilisateur INTEGER NOT NULL,
                        id_jeux INTEGER,
                        logo_propose VARCHAR(256) NOT NULL,
                        FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE,
                        FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux) ON DELETE CASCADE
);
CREATE TABLE Utilisateur(
                            id_utilisateur INTEGER PRIMARY KEY AUTOINCREMENT,
                            nom_utilisateur VARCHAR(256) NOT NULL,
                            mot_de_passe VARCHAR(256) NOT NULL,
                            email VARCHAR(256),
                            id_role INT NOT NULL DEFAULT 1,
                            UNIQUE(email),
                            FOREIGN KEY(id_role) REFERENCES Role(id_role)
);

CREATE TABLE Message(
                        id_message INTEGER PRIMARY KEY AUTOINCREMENT,
                        contenu VARCHAR(256),
                        date_message DATE,
                        id_utilisateur INT NOT NULL,
                        id_discussion INT NOT NULL,
                        FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur),
                        FOREIGN KEY(id_discussion) REFERENCES Discussion(id_discussion)
);


CREATE TABLE Effectuer(
   id_utilisateur INT,
   id_demande INT,
   PRIMARY KEY(id_utilisateur, id_demande),
   FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur),
   FOREIGN KEY(id_demande) REFERENCES Demande(id_demande)
);

CREATE TABLE Enregistrer_Bibliothèque_(
   id_utilisateur INT,
   id_jeux INT,
   PRIMARY KEY(id_utilisateur, id_jeux),
   FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur),
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux)
);

CREATE TABLE Donne_avis(
   id_utilisateur INT,
   id_jeux INT,
   description_avis VARCHAR(256),
   note INT,
   PRIMARY KEY(id_utilisateur, id_jeux),
   FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur),
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux)
);

CREATE TABLE Detient(
   id_jeux INT,
   id_genre INT,
   PRIMARY KEY(id_jeux, id_genre),
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux),
   FOREIGN KEY(id_genre) REFERENCES Genre(id_genre)
);

CREATE TABLE Suit(
   id_utilisateur INT,
   id_studio INT,
   date_abonnement DATE,
   PRIMARY KEY(id_utilisateur, id_studio),
   FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur),
   FOREIGN KEY(id_studio) REFERENCES Studio(id_studio)
);

CREATE TABLE Developper(
   id_jeux INT,
   id_studio INT,
   PRIMARY KEY(id_jeux, id_studio),
   FOREIGN KEY(id_jeux) REFERENCES Jeux(id_jeux),
   FOREIGN KEY(id_studio) REFERENCES Studio(id_studio)
);
CREATE TABLE Notification_demande(
                                     id_utilisateur INTEGER,
                                     id_demande INTEGER,
                                     date_notif_demande DATE,
                                     description_notif_demande VARCHAR(256),
                                     lue INTEGER NOT NULL DEFAULT 0,
                                     PRIMARY KEY(id_utilisateur, id_demande),
                                     FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE,
                                     FOREIGN KEY(id_demande) REFERENCES Demande(id_demande) ON DELETE CASCADE
);

CREATE TABLE Avoir(
   id_genre INT,
   id_extension INT,
   PRIMARY KEY(id_genre, id_extension),
   FOREIGN KEY(id_genre) REFERENCES Genre(id_genre),
   FOREIGN KEY(id_extension) REFERENCES Extension(id_extension)
);

/* tout modification est a faire direcement sur la console bdM.sqlite en allant sur
   licone Database chercher bdM.sqlite et clique droit dessus New -> New query et voila
   cliquer et selectionner les requete a executer et cliquer licone verte
 */
