import tkinter as tk
from tkinter import filedialog
import pandas as pd
from pandas.io.sas.sasreader import FilePath

import mysql.connector

def open_file_and_import_to_db():
    # Initialiser l'interface Tkinter
    root = tk.Tk()
    #root.withdraw()  # Masquer la fenêtre principale

    # Ouvrir une boîte de dialogue pour sélectionner un fichier Excel
    file_path = filedialog.askopenfilename(
        title="Sélectionnez un fichier Excel",
        filetypes=(("Fichiers Excel", "*.xlsx *.xls"), ("Tous les fichiers", "*.*"))
    )

    # Vérifier si un fichier a été sélectionné
    if not file_path:
        print("Aucun fichier sélectionné. Le programme est arrêté.")
        return  # Sortir de la fonction si aucun fichier n'est sélectionné

# Chemin vers le fichier Excel
#chemin_fichier_excel = r"C:\xampp\htdocs\stock\article.xlsx"

# Lire le fichier Excel dans un DataFrame pandas
df = pd.read_excel(FilePath)

df.columns = [str(col) for col in df.columns]


# Connexion à la base de données MySQL/MariaDB via mysql-connector-python
connexion_mysql = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="datastock"
)

# Créer un curseur pour exécuter les requêtes SQL
curseur = connexion_mysql.cursor()

# Remplacez 'nom_de_table' par le nom de votre table dans la base de données
nom_de_table = 'article'

# Convertir le DataFrame pandas en une liste de tuples pour l'insertion
valeurs = [tuple(x) for x in df.values]

# Générer la requête d'insertion
colonnes = ", ".join(df.columns)
valeurs_placeholders = ", ".join(["%s"] * len(df.columns))
requete_insertion = f"INSERT INTO {nom_de_table} (ref2,ref,designation,stock_initiale,stock,pump,rayon,casier,dateart,auteur) VALUES ({valeurs_placeholders})"

# Exécuter la requête d'insertion
curseur.executemany(requete_insertion, valeurs)

# Valider les modifications et fermer le curseur
connexion_mysql.commit()
curseur.close()

# Fermer la connexion à la base de données MySQL/MariaDB
connexion_mysql.close()

print("Les donnees ont ete importees avec succes.")
if __name__ == "__main__":
    open_file_and_import_to_db()
