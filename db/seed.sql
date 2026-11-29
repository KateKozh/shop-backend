INSERT INTO categories(name, slug) VALUES
 ('Часы','watches'), ('Подвески','pendants'), ('Чокеры','chokers'), ('Кольца','rings');

INSERT INTO products(category_id, name, description, price, stock, image_url, material) VALUES
 (1,'Часы «Bimbo girl»','Часы с розовым циферблатом',3500,5,'/img/watch-1.jpg','металл'),
 (1,'Часы «Night»','Часы с черным циферблатом',3500,3,'/img/watch-2.jpg','металл'),
 (1,'Часы «Let down»','Часы с черным циферблатом',3500,4,'/img/watch-3.jpg','металл'),
 (1,'Часы «My moon»','Часы с мерцающим циферблатом',4000,6,'/img/watch-4.jpg','металл'),
 (1,'Часы «Black parade»','Часы с черным циферблатом',3500,2,'/img/watch-5.jpg','металл'),
 (2,'Подвеска «Dracula»','Подвеска из камней',2000,8,'/img/pendant-1.jpg','металл'),
 (2,'Подвеска «Ultraviolence»','Подвеска с камнем',2800,10,'/img/pendant-2.jpg','серебро'),
 (2,'Подвеска «Flowers»','Подвеска - цветок',1000,7,'/img/pendant-3.jpg','металл'),
 (3,'Чокер «Love crime»','Чокер из кожи',2000,12,'/img/choker-1.jpg','металл'),
 (2,'Брелок-подвеска','Брелок',1500,9,'/img/pendant-4.jpg','металл'),
 (4,'Кольца «Vampire Empire»','Набор колец',8000,15,'/img/ring-1.jpg','металл'),
 (4,'Кольцо «Dinastya»','Кольцо с узором',2000,6,'/img/ring-2.jpg','серебро'),
 (4,'Кольцо «Is my virtue»','Кольцо с камнем',1800,5,'/img/ring-3.jpg','серебро'),
 (4,'Кольцо «Crystal rings»','Кольцо с камнем',1500,8,'/img/ring-4.jpg','серебро'),
 (4,'Кольцо серебряное','Массивное серебряное кольцо',1000,3,'/img/ring-5.jpg','серебро 925');
