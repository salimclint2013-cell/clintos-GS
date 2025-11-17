import pandas as pd
import mysql.connector
from tkinter import Tk
from tkinter.filedialog import askopenfilename

# Boîte de dialogue pour choisir le fichier Excel
Tk().withdraw()  # Cacher la fenêtre Tkinter
file_path  = askopenfilename(title="Choisir un fichier Excel", filetypes=[("Fichiers Excel", "*.xlsx *.xls")])

if file_path :
    # Lire le fichier Excel
    df = pd.read_excel(file_path )

    df.columns = [str(col) for col in df.columns]

    # Connexion à la base de données
    connexion_mysql = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="datastock"
    )

    curseur = connexion_mysql.cursor()
    nom_de_table = 'article'
    valeurs = [tuple(x) for x in df.values]
    valeurs_placeholders = ", ".join(["%s"] * len(df.columns))
    
    # ⚠️ Assure-toi que l’ordre des colonnes dans Excel correspond bien à celui de la table
    requete_insertion = f"""
    INSERT INTO {nom_de_table} 
    (ref2, ref, designation, stock_initiale, stock, pump, rayon, casier, dateart,DmL auteur)
    VALUES ({valeurs_placeholders})
    """

    curseur.executemany(requete_insertion, valeurs)
    connexion_mysql.commit()
    curseur.close()
    connexion_mysql.close()

    print("Les donnees ont ete importees avec succes.")
else:
    print("Aucun fichier sélectionné.")
