
from lib2to3.pgen2.pgen import DFAState
from xml.etree.ElementInclude import include
import pandas as pd
import mysql.connector


# Chemin vers le fichier Excel
chemin_fichier_excel = r"C:\xampp\htdocs\stock\article.csv"

# Lire le fichier Excel dans un DataFrame pandas
df=pd.read_excel(chemin_fichier_excel)


# Connexion à la base de données MySQL/MariaDB via mysql-connector-python
connexion_mysql = mysql.connector.connect(
    host="localhost:90",
    user="root",
    password="",
    database="datastock"
)

# Créer un curseur pour exécuter les requêtes SQL
curseur = connexion_mysql.cursor()

# Remplacez 'nom_de_table' par le nom de votre table dans la base de données
nom_de_table = 'article'

# Convertir le DataFrame pandas en une liste de tuples pour l'insertion
valeurs = [tuple(x) for x in DFAState.values]

# Générer la requête d'insertion
requete_insertion = f"INSERT INTO {nom_de_table} VALUES ({', '.join(['%s'] * len(df.columns))})"

# Exécuter la requête d'insertion
curseur.executemany(requete_insertion, valeurs)

# Valider les modifications et fermer le curseur
connexion_mysql.commit()
curseur.close()

# Fermer la connexion à la base de données MySQL/MariaDB
connexion_mysql.close()
