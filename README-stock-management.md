# Gestion des Stocks - Station Service

## Architecture
```
Produit → Citerne (stock_actuel L) → Pompe → Vente
  ↑
Fournisseur → Approvisionnement
```

## Flux Opérationnel

### 1. **Configuration initiale**
```
1. Ajouter Produits : /produits/create
2. Ajouter Citernes
