CREATE TABLE Personnes(
    idPers INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    postNom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255),
    telephone VARCHAR(20),
    sexe VARCHAR(2) NOT NULL,
    email VARCHAR(255) ,
    icone VARCHAR(255),
    PRIMARY KEY (idPers)
)

CREATE TABLE Administrateurs(
    idPers INT UNSIGNED NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (idPers),
    CONSTRAINT adminContrainte
        FOREIGN KEY (idPers)
        REFERENCES Personnes (idPers)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE Etudiants(
    idPers INT UNSIGNED NOT NULL,
    matricule INT UNSIGNED NOT NULL , 
    faculte VARCHAR(1500) NOT NULL,
    promotion VARCHAR (10) NOT NULL,
    filiaire VARCHAR (255) NOT NULL, 
    UNIQUE (matricule),
    PRIMARY KEY matricule,
    CONSTRAINT etudiantContrainte
        FOREIGN KEY idPers
        REFERENCES Personnes (idPers)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE Status(
    idStatus INT UNSIGNED NOT NULL AUTOINCREMENT,
    nomStatus VARCHAR(1000) NOT NULL,
    UNIQUE (nomStatus)
    PRIMARY KEY idStatus
)
CREATE TABLE Election(
    idVote INT UNSIGNED NOT NULL AUTOINCREMENT,
    designation VARCHAR(2000) NOT NULL,
    dateDebut DATETIME NOT NULL,
    dateFin DATETIME NOT NULL,
    etat VARCHAR (500) NOT NULL,
    PRIMARY KEY idVote
)
CREATE TABLE PointDeVote(
    idPointVote INT UNSIGNED NOT NULL AUTO_INCREMENT,
    adresseIp  VARCHAR(1000) NOT NULL,
    nom VARCHAR(1500) NOT NULL,
    adressePysique VARCHAR(2000) NOT NULL,
    status VARCHAR(15) NOT NULL,
    UNIQUE (adresseIp),
    PRIMARY KEY idPointVote
)
CREATE TABLE statuspersonne(
        idPers INT UNSIGNED NOT NULL,
    idVote INT UNSIGNED NOT NULL,
    niveau INT UNSIGNED NOT NULL,
    commentaire VARCHAR(2000),
    PRIMARY KEY (idPers,idVote),
    CONSTRAINT st_const_id
        FOREIGN KEY (idPers)
        REFERENCES  Personnes (idPers)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT st_const_idS
        FOREIGN KEY (idVote)
        REFERENCES Status (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
)
CREATE TABLE PointDeVoteElection(
    id INT UNSIGNED NOT NULL AUTO_INCREMENT, 
    idVote INT UNSIGNED NOT NULL ,
    idPointVote INT UNSIGNED NOT NULL ,
    UNIQUE (id),
    PRIMARY KEY (idVote,idPointVote)
    CONSTRAINT st_const_Vote
        FOREIGN KEY (idVote)
        REFERENCES Election (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT st_const_VotePoint
        FOREIGN KEY idPointVote
        REFERENCES PointDeVote (idPointVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE TemoinsPointVoteElection(
    id INT UNSIGNED NOT NULL ,
    idPers INT UNSIGNED NOT NULL,
    PRIMARY KEY (id,idPers),
    CONSTRAINT st_const_VoteTemoins
        FOREIGN KEY id
        REFERENCES PointDeVoteElection (id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT st_const_VotePoinTemoin
        FOREIGN KEY idPers
        REFERENCES Personnes (idPers)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE VoteExprime(
    idVote INT UNSIGNED NOT NULL ,
    matricule INT UNSIGNED NOT NULL ,
    dateVote DATETIME NOT NULL,
    reponse VARCHAR(500),
    PRIMARY KEY (idVote,matricule),
    CONSTRAINT const_vote
        FOREIGN KEY idVote
        REFERENCES Election (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT const_Etu
        FOREIGN KEY matricule
        REFERENCES Etudians (matricule)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE VoteCandidat(
    idVote INT UNSIGNED NOT NULL ,
    matricule INT UNSIGNED NOT NULL ,
    voixObtenue VARCHAR(255),
    dateElection DATETIME NOT NULL,
    PRIMARY KEY (idVote,matricule),
        CONSTRAINT const_voteC
        FOREIGN KEY idVote
        REFERENCES Election (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT const_EtuC
        FOREIGN KEY matricule
        REFERENCES Etudians (matricule)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
)
CREATE TABLE CombinaisonElection(
    id INT UNSIGNED NOT NULL AUTO_INCREMENT, 
    idElectionPrimaire INT UNSIGNED NOT NULL ,
    idElectionSecondaire INT UNSIGNED NOT NULL ,
    UNIQUE(id),
    PRIMARY KEY (idElectionPrimaire,idElectionSecondaire),
    CONSTRAINT st_const_Combin_Electone
        FOREIGN KEY (idElectionPrimaire)
        REFERENCES Election (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT st_const_Combin_Electtwo
        FOREIGN KEY (idElectionSecondaire)
        REFERENCES Election (idVote)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
)