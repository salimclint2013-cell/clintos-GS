import pandas as pd

# Charger le fichier Excel dans un DataFrame
df = pd.read_excel('C:\xampp\htdocs\stock\article.xlsx')

# Afficher les premières lignes du DataFrame
print(df.head())
