USE sarawak_heritage_market;
INSERT INTO categories(name) SELECT 'Pua Kumbu Textiles' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Pua Kumbu Textiles');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Pua Kumbu Table Runner','A woven textile piece with a geometric pattern in warm earthy tones.',189.90,5,''
FROM categories c WHERE c.name='Pua Kumbu Textiles' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Pua Kumbu Table Runner');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Iban Weave Cushion Cover','A woven textile piece with a geometric pattern in warm earthy tones.',34.00,6,''
FROM categories c WHERE c.name='Pua Kumbu Textiles' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Iban Weave Cushion Cover');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Woven Wall Panel','A woven textile piece with a geometric pattern in warm earthy tones.',43.00,7,''
FROM categories c WHERE c.name='Pua Kumbu Textiles' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Woven Wall Panel');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Handwoven Placemat','A woven textile piece with a geometric pattern in warm earthy tones.',52.00,8,''
FROM categories c WHERE c.name='Pua Kumbu Textiles' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Handwoven Placemat');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Geometric Textile Pouch','A woven textile piece with a geometric pattern in warm earthy tones.',61.00,9,''
FROM categories c WHERE c.name='Pua Kumbu Textiles' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Geometric Textile Pouch');
INSERT INTO categories(name) SELECT 'Beadwork' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Beadwork');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Beaded Bracelet','A colourful beadwork piece assembled from small beads in a geometric design.',38.00,5,''
FROM categories c WHERE c.name='Beadwork' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Beaded Bracelet');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Beaded Collar Necklace','A colourful beadwork piece assembled from small beads in a geometric design.',47.00,6,''
FROM categories c WHERE c.name='Beadwork' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Beaded Collar Necklace');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Seed Bead Earrings','A colourful beadwork piece assembled from small beads in a geometric design.',56.00,7,''
FROM categories c WHERE c.name='Beadwork' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Seed Bead Earrings');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Beaded Key Ring','A colourful beadwork piece assembled from small beads in a geometric design.',65.00,8,''
FROM categories c WHERE c.name='Beadwork' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Beaded Key Ring');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Beaded Bag Charm','A colourful beadwork piece assembled from small beads in a geometric design.',74.00,9,''
FROM categories c WHERE c.name='Beadwork' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Beaded Bag Charm');
INSERT INTO categories(name) SELECT 'Rattan Crafts' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Rattan Crafts');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Rattan Basket','A woven rattan piece with a natural finish and visible fibres.',51.00,5,''
FROM categories c WHERE c.name='Rattan Crafts' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Rattan Basket');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Rattan Coaster Set','A woven rattan piece with a natural finish and visible fibres.',60.00,6,''
FROM categories c WHERE c.name='Rattan Crafts' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Rattan Coaster Set');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Woven Storage Tray','A woven rattan piece with a natural finish and visible fibres.',69.00,7,''
FROM categories c WHERE c.name='Rattan Crafts' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Woven Storage Tray');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Rattan Market Bag','A woven rattan piece with a natural finish and visible fibres.',78.00,8,''
FROM categories c WHERE c.name='Rattan Crafts' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Rattan Market Bag');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Rattan Small Bowl','A woven rattan piece with a natural finish and visible fibres.',87.00,9,''
FROM categories c WHERE c.name='Rattan Crafts' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Rattan Small Bowl');
INSERT INTO categories(name) SELECT 'Wood Carvings' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name='Wood Carvings');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Wooden Hornbill','A carved wooden piece with a smooth finish and visible wood grain.',64.00,5,''
FROM categories c WHERE c.name='Wood Carvings' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Wooden Hornbill');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Carved Wooden Spoon','A carved wooden piece with a smooth finish and visible wood grain.',73.00,6,''
FROM categories c WHERE c.name='Wood Carvings' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Carved Wooden Spoon');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Carved Desk Ornament','A carved wooden piece with a smooth finish and visible wood grain.',82.00,7,''
FROM categories c WHERE c.name='Wood Carvings' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Carved Desk Ornament');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Engraved Wooden Box','A carved wooden piece with a smooth finish and visible wood grain.',91.00,8,''
FROM categories c WHERE c.name='Wood Carvings' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Engraved Wooden Box');
INSERT INTO products(category_id,name,description,price,stock,image_path)
SELECT c.id,'Wooden Leaf Pendant','A carved wooden piece with a smooth finish and visible wood grain.',100.00,9,''
FROM categories c WHERE c.name='Wood Carvings' AND NOT EXISTS (SELECT 1 FROM products p WHERE p.category_id=c.id AND p.name='Wooden Leaf Pendant');
