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
    params=[]

for index, row in df.iterrows():
    ref = row['Reference']
    stock_init_new= row['Quantite_Inventaire']
    stock_new= row['Quantite_Inventaire']
    date_new=row['Date_Inventaire']

    params.append((stock_init_new, stock_new, date_new, ref))
    
    nom_de_table = 'article'
    #valeurs = [tuple(x) for x in df.values]
    #valeurs_placeholders = ", ".join(["%s"] * len(df.columns))
    
    # ⚠️ Assure-toi que l’ordre des colonnes dans Excel correspond bien à celui de la table
    requete_update = f"""
    UPDATE {nom_de_table} 
    SET stock_initiale=%s,stock=%s,dateart=%s
    WHERE ref=%s

    """
try:
    curseur.executemany(requete_update, params)
    connexion_mysql.commit()
    print("Les donnees ont ete mises à jour avec succes.")
except Exception as e:
    print("Erreur pendant l'update :", e)
finally:
    curseur.close()
    connexion_mysql.close()

 
