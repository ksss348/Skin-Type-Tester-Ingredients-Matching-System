% ------------------------------------------------------------
%  SKIN TYPE DETERMINATION RULES
% ------------------------------------------------------------


determine_skin_type(Q4, _, _, "Sensitive Skin") :- Q4 =:= 4, !.
determine_skin_type(_, Score, _, "Dry Skin") :- Score =< 13, !.
determine_skin_type(_, Score, _, "Normal Skin") :- Score =< 20, !.
determine_skin_type(_, Score, _, "Combination Skin") :- Score =< 27, !.
determine_skin_type(_, _, _, "Oily Skin").


% ------------------------------------------------------------
%  INGREDIENT FACTS 
% ------------------------------------------------------------

% ----- Dry Skin -----
ingredient("Dry Skin", "Hyaluronic Acid", "Deeply hydrates by holding 1000x its weight in water.").
ingredient("Dry Skin", "Ceramides", "Restores the skin barrier to prevent moisture loss.").
ingredient("Dry Skin", "Glycerin", "A powerful humectant that pulls moisture into the skin.").
ingredient("Dry Skin", "Squalane", "Mimics natural skin oils to soften and nourish.").

% ----- Oily Skin -----
ingredient("Oily Skin", "Salicylic Acid (BHA)", "Exfoliates inside pores to prevent acne and control oil.").
ingredient("Oily Skin", "Niacinamide", "Regulates sebum production and minimizes pore appearance.").
ingredient("Oily Skin", "Kaolin Clay", "Absorbs excess oil and detoxifies the skin.").
ingredient("Oily Skin", "Tea Tree Oil", "Natural antibacterial properties to fight breakouts.").

% ----- Sensitive Skin -----
ingredient("Sensitive Skin", "Centella Asiatica (Cica)", "Calms irritation and speeds up skin healing.").
ingredient("Sensitive Skin", "Aloe Vera", "Provides instant cooling and soothing relief.").
ingredient("Sensitive Skin", "Panthenol (Vitamin B5)", "Strengthens the skin barrier and reduces redness.").
ingredient("Sensitive Skin", "Allantoin", "Gently heals and protects sensitive areas.").

% ----- Normal Skin -----
ingredient("Normal Skin", "Vitamin C", "Brightens the complexion and provides antioxidants.").
ingredient("Normal Skin", "Peptides", "Supports collagen production for firm skin.").
ingredient("Normal Skin", "Retinol", "Promotes cell turnover to keep skin looking youthful.").
ingredient("Normal Skin", "Vitamin E", "Protects against environmental damage.").

% ----- Combination Skin -----
ingredient("Combination Skin", "Hyaluronic Acid", "Hydrates dry areas without being heavy.").
ingredient("Combination Skin", "Niacinamide", "Balances the T-zone and improves overall texture.").
ingredient("Combination Skin", "Witch Hazel", "Gently tones and controls oil on the forehead/nose.").
ingredient("Combination Skin", "Rosehip Oil", "Nourishes dry patches while being non-comedogenic.").


% ------------------------------------------------------------
%  QUERY PREDICATES 
% ------------------------------------------------------------

get_recommendations(Type, List) :-
    findall(Name, ingredient(Type, Name, _), List).

get_ingredient_details(Name, Description) :-
    ingredient(_, Name, Description).