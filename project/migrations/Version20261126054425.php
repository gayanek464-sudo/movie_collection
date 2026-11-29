<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126054425 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create movie table and insert movies';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE movie (
            id INT AUTO_INCREMENT NOT NULL,
            title VARCHAR(255) NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            director VARCHAR(255) NOT NULL,
            genre VARCHAR(100) NOT NULL,
            release_year INT NOT NULL,
            rating NUMERIC(3, 1) DEFAULT NULL,
            description LONGTEXT DEFAULT NULL,
            poster VARCHAR(255) DEFAULT NULL,
            duration INT DEFAULT NULL,
            language VARCHAR(100) DEFAULT NULL,
            country VARCHAR(100) DEFAULT NULL,
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql("
            INSERT INTO movie
            (title, image_url, director, genre, release_year, rating, description, poster, duration, language, country)
            VALUES
            ('The Shawshank Redemption', 'https://image.tmdb.org/t/p/w500/9cqNxx0GxF0bflZmeSMuL5tnGzr.jpg', 'Frank Darabont', 'Drama', 1994, 9.3, 'Two prisoners form a strong friendship while facing life in prison.', NULL, 142, 'English', 'USA'),
            ('The Godfather', 'https://image.tmdb.org/t/p/w500/3bhkrj58Vtu7enYsRolD1fZdja1.jpg', 'Francis Ford Coppola', 'Drama', 1972, 9.2, 'The story of a powerful Italian-American crime family.', NULL, 175, 'English', 'USA'),
            ('Schindlers List', 'https://image.tmdb.org/t/p/w500/sF1U4EUQS8YHUYjNl3pMGNIQyr0.jpg', 'Steven Spielberg', 'Drama', 1993, 9.0, 'A businessman saves Jewish refugees during World War II.', NULL, 195, 'English', 'USA'),
            ('Forrest Gump', 'https://image.tmdb.org/t/p/w500/Cw4hIUIAmSYfK9QfaUW5igp9La.jpg', 'Robert Zemeckis', 'Drama', 1994, 8.8, 'A simple man experiences extraordinary events throughout his life.', NULL, 142, 'English', 'USA'),
            ('The Green Mile', 'https://image.tmdb.org/t/p/w500/8VG8fDNiy50H4FedGwdSVUPoaJe.jpg', 'Frank Darabont', 'Drama', 1999, 8.6, 'A prison guard discovers something extraordinary about a prisoner.', NULL, 189, 'English', 'USA'),
            ('Good Will Hunting', 'https://image.tmdb.org/t/p/w500/z2FnLKpFi1HPO7BEJxdkv6hpJSU.jpg', 'Gus Van Sant', 'Drama', 1997, 8.3, 'A young genius struggles to find his place in the world.', NULL, 126, 'English', 'USA'),
            ('A Beautiful Mind', 'https://image.tmdb.org/t/p/w500/rEIg5yJdNOt9fmX4P8gU9LeNoTQ.jpg', 'Ron Howard', 'Drama', 2001, 8.2, 'A brilliant mathematician faces personal and professional challenges.', NULL, 135, 'English', 'USA'),
            ('The Pursuit of Happyness', 'https://image.tmdb.org/t/p/w500/lBYOKAMcxIvuk9s9hMuecB9dPBV.jpg', 'Gabriele Muccino', 'Drama', 2006, 8.0, 'A father struggles to build a better life for his son.', NULL, 117, 'English', 'USA'),
            ('Whiplash', 'https://image.tmdb.org/t/p/w500/7fn624j5lj3xTme2SgiLCeuedmO.jpg', 'Damien Chazelle', 'Drama', 2014, 8.5, 'A young drummer faces an extremely demanding music teacher.', NULL, 106, 'English', 'USA'),
            ('The Pianist', 'https://image.tmdb.org/t/p/w500/2hFvxCCWrTmCYwfy7yum0GKRi3Y.jpg', 'Roman Polanski', 'Drama', 2002, 8.5, 'A pianist struggles to survive during World War II.', NULL, 150, 'English', 'Poland'),
            ('The Intouchables', 'https://image.tmdb.org/t/p/w500/1QU7HKgsQbGpzsJbJK4pAVQV9F5.jpg', 'Olivier Nakache', 'Comedy', 2011, 8.5, 'An unusual friendship develops between a wealthy man and his caregiver.', NULL, 112, 'French', 'France'),
            ('The Grand Budapest Hotel', 'https://image.tmdb.org/t/p/w500/eWdyYQreja6JGCzqHWXpWHDrrPo.jpg', 'Wes Anderson', 'Comedy', 2014, 8.1, 'A hotel concierge becomes involved in an unexpected adventure.', NULL, 99, 'English', 'USA'),
            ('Home Alone', 'https://image.tmdb.org/t/p/w500/onTSipZ8R3bliBdKfPtsDuHTdlL.jpg', 'Chris Columbus', 'Comedy', 1990, 7.7, 'A young boy protects his house from two burglars.', NULL, 103, 'English', 'USA'),
            ('The Mask', 'https://image.tmdb.org/t/p/w500/jPC2eYub74zwf2tPGVtzSlBW6Oy.jpg', 'Chuck Russell', 'Comedy', 1994, 6.9, 'A shy bank employee discovers a magical mask.', NULL, 101, 'English', 'USA'),
            ('Groundhog Day', 'https://image.tmdb.org/t/p/w500/gCgt1WARPZaXnq523ySQEUKinCs.jpg', 'Harold Ramis', 'Comedy', 1993, 8.0, 'A man repeatedly experiences the same day.', NULL, 101, 'English', 'USA'),
            ('Bruce Almighty', 'https://image.tmdb.org/t/p/w500/wqkWrOFtYnZSvIMu8Lsmz7WIvKC.jpg', 'Tom Shadyac', 'Comedy', 2003, 6.8, 'A television reporter receives extraordinary powers.', NULL, 101, 'English', 'USA'),
            ('Mr. Bean Holiday', 'https://image.tmdb.org/t/p/w500/bSSx9Sq6irWwN9NTQmoT9KE8kXn.jpg', 'Steve Bendelack', 'Comedy', 2007, 6.4, 'Mr. Bean travels to France and causes hilarious situations.', NULL, 90, 'English', 'UK'),
            ('The Truman Show', 'https://image.tmdb.org/t/p/w500/vuza0WqY239yBXOadKlGwJsZJFE.jpg', 'Peter Weir', 'Comedy', 1998, 8.2, 'A man discovers that his entire life may be a television show.', NULL, 103, 'English', 'USA'),
            ('Yes Man', 'https://image.tmdb.org/t/p/w500/8Vk2nQF1kY34x53YnWd5zDaTht.jpg', 'Peyton Reed', 'Comedy', 2008, 6.8, 'A man decides to say yes to every opportunity.', NULL, 104, 'English', 'USA'),
            ('The Devil Wears Prada', 'https://image.tmdb.org/t/p/w500/8912AsVuS7Sj915apArUFbv6F9L.jpg', 'David Frankel', 'Comedy', 2006, 6.9, 'A young journalist starts working for a demanding fashion editor.', NULL, 109, 'English', 'USA'),
            ('The Dark Knight', 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg', 'Christopher Nolan', 'Action', 2008, 9.0, 'Batman faces his most dangerous enemy, the Joker.', NULL, 152, 'English', 'USA'),
            ('Gladiator', 'https://image.tmdb.org/t/p/w500/aDb548BOkFfI4nFm0kx8A3Ezh7H.jpg', 'Ridley Scott', 'Action', 2000, 8.5, 'A Roman general seeks revenge after losing everything.', NULL, 155, 'English', 'USA'),
            ('The Matrix', 'https://image.tmdb.org/t/p/w500/dXNAPwY7VrqMAo51EKhhCJfaGb5.jpg', 'Lana Wachowski', 'Action', 1999, 8.7, 'A hacker discovers the truth about the world around him.', NULL, 136, 'English', 'USA'),
            ('John Wick', 'https://image.tmdb.org/t/p/w500/wXqWR7dHncNRbxoEGybEy7QTe9h.jpg', 'Chad Stahelski', 'Action', 2014, 7.4, 'A retired assassin returns to his dangerous past.', NULL, 101, 'English', 'USA'),
            ('Mad Max Fury Road', 'https://image.tmdb.org/t/p/w500/ulcAi4dKpAjHwYGS08vNyx9H6I9.jpg', 'George Miller', 'Action', 2015, 8.1, 'Survivors fight for freedom in a dangerous desert world.', NULL, 120, 'English', 'Australia'),
            ('Mission Impossible Fallout', 'https://image.tmdb.org/t/p/w500/AkJQpZp9WoNdj7pLYSj1L0RcMMN.jpg', 'Christopher McQuarrie', 'Action', 2018, 7.7, 'An agent races against time to prevent a global disaster.', NULL, 147, 'English', 'USA'),
            ('Top Gun Maverick', 'https://image.tmdb.org/t/p/w500/n0YuM4f5lvGAP6MAW2kBIzugXnc.jpg', 'Joseph Kosinski', 'Action', 2022, 8.2, 'A legendary pilot trains a new generation of fighter pilots.', NULL, 130, 'English', 'USA'),
            ('Die Hard', 'https://image.tmdb.org/t/p/w500/7Bjd8kfmDSOzpmhySpEhkUyK2oH.jpg', 'John McTiernan', 'Action', 1988, 8.2, 'A police officer fights terrorists in a skyscraper.', NULL, 132, 'English', 'USA'),
            ('300', 'https://image.tmdb.org/t/p/w500/h7Lcio0c9ohxPhSZg42eTlKIVVY.jpg', 'Zack Snyder', 'Action', 2006, 7.6, 'Spartan warriors fight against a massive Persian army.', NULL, 117, 'English', 'USA'),
            ('The Equalizer', 'https://image.tmdb.org/t/p/w500/9u4yW7yPA0BQ2pv9XwiNzItwvp8.jpg', 'Antoine Fuqua', 'Action', 2014, 7.3, 'A former intelligence agent helps people in danger.', NULL, 132, 'English', 'USA'),
            ('Interstellar', 'https://image.tmdb.org/t/p/w500/yQvGrMoipbRoddT0ZR8tPoR7NfX.jpg', 'Christopher Nolan', 'Sci-Fi', 2014, 8.7, 'A group of astronauts searches for a new home for humanity.', NULL, 169, 'English', 'USA'),
            ('Inception', 'https://image.tmdb.org/t/p/w500/xlaY2zyzMfkhk0HSC5VUwzoZPU1.jpg', 'Christopher Nolan', 'Sci-Fi', 2010, 8.8, 'A thief enters peoples dreams to steal information.', NULL, 148, 'English', 'USA'),
            ('The Prestige', 'https://image.tmdb.org/t/p/w500/Ag2B2KHKQPukjH7WutmgnnSNurZ.jpg', 'Christopher Nolan', 'Sci-Fi', 2006, 8.5, 'Two rival magicians compete to create the greatest illusion.', NULL, 130, 'English', 'USA'),
            ('Arrival', 'https://image.tmdb.org/t/p/w500/pEzNVQfdzYDzVK0XqxERIw2x2se.jpg', 'Denis Villeneuve', 'Sci-Fi', 2016, 7.9, 'A linguist tries to communicate with mysterious visitors.', NULL, 116, 'English', 'USA'),
            ('The Martian', 'https://image.tmdb.org/t/p/w500/5BHuvQ6p9kfc091Z8RiFNhCwL4b.jpg', 'Ridley Scott', 'Sci-Fi', 2015, 8.0, 'An astronaut struggles to survive alone on Mars.', NULL, 144, 'English', 'USA'),
            ('Blade Runner 2049', 'https://image.tmdb.org/t/p/w500/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg', 'Denis Villeneuve', 'Sci-Fi', 2017, 8.0, 'A detective discovers a secret that could change society.', NULL, 164, 'English', 'USA'),
            ('Gravity', 'https://image.tmdb.org/t/p/w500/kZ2nZw8D681aphje8NJi8EfbL1U.jpg', 'Alfonso Cuaron', 'Sci-Fi', 2013, 7.7, 'Two astronauts struggle to survive in space.', NULL, 91, 'English', 'USA'),
            ('The Terminator', 'https://image.tmdb.org/t/p/w500/qvktm0BHcnmDpul4Hz01GIazWPr.jpg', 'James Cameron', 'Sci-Fi', 1984, 8.1, 'A cyborg travels through time to change the future.', NULL, 107, 'English', 'USA'),
            ('Avatar', 'https://image.tmdb.org/t/p/w500/gKY6q7SjCkAU6FqvqWybDYgUKIF.jpg', 'James Cameron', 'Sci-Fi', 2009, 7.9, 'A soldier discovers a beautiful alien world.', NULL, 162, 'English', 'USA'),
            ('Dune', 'https://image.tmdb.org/t/p/w500/v1tRXZ4JtD2Iv6fjkPvT4GiwslV.jpg', 'Denis Villeneuve', 'Sci-Fi', 2021, 8.0, 'A young man becomes involved in the struggle for a desert planet.', NULL, 155, 'English', 'USA'),
            ('The Lord of the Rings The Return of the King', 'https://image.tmdb.org/t/p/w500/rCzpDGLbOoPwLjy3OAm5NUPOTrC.jpg', 'Peter Jackson', 'Fantasy', 2003, 9.0, 'The final battle for Middle-earth begins.', NULL, 201, 'English', 'New Zealand'),
            ('The Lord of the Rings The Fellowship of the Ring', 'https://image.tmdb.org/t/p/w500/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg', 'Peter Jackson', 'Fantasy', 2001, 8.9, 'A young hobbit begins a dangerous journey.', NULL, 178, 'English', 'New Zealand'),
            ('Harry Potter and the Prisoner of Azkaban', 'https://image.tmdb.org/t/p/w500/aWxwnYoe8p2d2fcxOqtvAtJ72Rw.jpg', 'Alfonso Cuaron', 'Fantasy', 2004, 7.9, 'Harry discovers more about his mysterious past.', NULL, 142, 'English', 'UK'),
            ('Harry Potter and the Deathly Hallows Part 2', 'https://image.tmdb.org/t/p/w500/c54HpQmuwXjHq2C9wmoACjxoom3.jpg', 'David Yates', 'Fantasy', 2011, 8.1, 'The final battle between Harry and Voldemort takes place.', NULL, 130, 'English', 'UK'),
            ('The Hobbit An Unexpected Journey', 'https://image.tmdb.org/t/p/w500/yHA9Fc37VmpUA5UncTxxo3rTGVA.jpg', 'Peter Jackson', 'Fantasy', 2012, 7.8, 'Bilbo Baggins joins a dangerous adventure.', NULL, 169, 'English', 'New Zealand'),
            ('Pirates of the Caribbean The Curse of the Black Pearl', 'https://image.tmdb.org/t/p/w500/poHwCZeWzJCShH7tOjg8RIoyjcw.jpg', 'Gore Verbinski', 'Fantasy', 2003, 8.1, 'Captain Jack Sparrow searches for a cursed treasure.', NULL, 143, 'English', 'USA'),
            ('The Chronicles of Narnia', 'https://image.tmdb.org/t/p/w500/iREd0rNCjYdf5Ar0vfaW32yrkm.jpg', 'Andrew Adamson', 'Fantasy', 2005, 6.9, 'Children discover a magical world hidden inside a wardrobe.', NULL, 143, 'English', 'USA'),
            ('Doctor Strange', 'https://image.tmdb.org/t/p/w500/uGBVj3bEbCoZbDjjl9wTxcygko1.jpg', 'Scott Derrickson', 'Fantasy', 2016, 7.5, 'A surgeon discovers the world of mystical powers.', NULL, 115, 'English', 'USA'),
            ('Fantastic Beasts and Where to Find Them', 'https://image.tmdb.org/t/p/w500/h6NYfVUyM6CDURtZSnBpz647Ldd.jpg', 'David Yates', 'Fantasy', 2016, 7.2, 'A wizard accidentally releases magical creatures in New York.', NULL, 132, 'English', 'UK'),
            ('Stardust', 'https://image.tmdb.org/t/p/w500/le1gPiqeWrCj5FkjBtcF9clFmdX.jpg', 'Matthew Vaughn', 'Fantasy', 2007, 7.6, 'A young man enters a magical world to find a fallen star.', NULL, 127, 'English', 'UK'),
            ('Se7en', 'https://image.tmdb.org/t/p/w500/191nKfP0ehp3uIvWqgPbFmI4lv9.jpg', 'David Fincher', 'Thriller', 1995, 8.6, 'Two detectives investigate a series of mysterious murders.', NULL, 127, 'English', 'USA'),
            ('Shutter Island', 'https://image.tmdb.org/t/p/w500/nrmXQ0zcZUL8jFLrakWc90IR8z9.jpg', 'Martin Scorsese', 'Thriller', 2010, 8.2, 'A detective investigates the disappearance of a patient.', NULL, 138, 'English', 'USA'),
            ('The Silence of the Lambs', 'https://image.tmdb.org/t/p/w500/uS9m8OBk1A8eM9I042bx8XXpqAq.jpg', 'Jonathan Demme', 'Thriller', 1991, 8.6, 'An FBI trainee seeks help from a dangerous prisoner.', NULL, 118, 'English', 'USA'),
            ('Gone Girl', 'https://image.tmdb.org/t/p/w500/ts996lKsxvjkO2yiYG0ht4qAicO.jpg', 'David Fincher', 'Thriller', 2014, 8.1, 'A man becomes the main suspect after his wife disappears.', NULL, 149, 'English', 'USA'),
            ('Prisoners', 'https://image.tmdb.org/t/p/w500/uhviyknTT5cEQXbn6vWIqfM4vGm.jpg', 'Denis Villeneuve', 'Thriller', 2013, 8.2, 'A father searches for his missing daughter.', NULL, 153, 'English', 'USA'),
            ('The Sixth Sense', 'https://image.tmdb.org/t/p/w500/vOyfUXNFSnaTk7Vk5AjpsKTUWsu.jpg', 'M. Night Shyamalan', 'Thriller', 1999, 8.2, 'A psychologist helps a boy who sees mysterious things.', NULL, 107, 'English', 'USA'),
            ('The Others', 'https://image.tmdb.org/t/p/w500/p8g1vlTvpM6nr2hMMiZ1fUlKF0D.jpg', 'Alejandro Amenabar', 'Thriller', 2001, 7.6, 'A mother experiences strange events in her old house.', NULL, 104, 'English', 'Spain'),
            ('Black Swan', 'https://image.tmdb.org/t/p/w500/viWheBd44bouiLCHgNMvahLThqx.jpg', 'Darren Aronofsky', 'Thriller', 2010, 8.0, 'A ballerina struggles with pressure and perfection.', NULL, 108, 'English', 'USA'),
            ('The Game', 'https://image.tmdb.org/t/p/w500/eRInC7NTiDkt6dnm7Ryzu4hQZEs.jpg', 'David Fincher', 'Thriller', 1997, 7.7, 'A wealthy man participates in a mysterious game.', NULL, 129, 'English', 'USA'),
            ('Nightcrawler', 'https://image.tmdb.org/t/p/w500/j9HrX8f7GbZQm1BrBiR40uFQZSb.jpg', 'Dan Gilroy', 'Thriller', 2014, 7.8, 'A freelance journalist searches for disturbing crime stories.', NULL, 117, 'English', 'USA'),
            ('Pulp Fiction', 'https://image.tmdb.org/t/p/w500/vQWk5YBFWF4bZaofAbv0tShwBvQ.jpg', 'Quentin Tarantino', 'Crime', 1994, 8.9, 'Several connected stories unfold in the criminal underworld.', NULL, 154, 'English', 'USA'),
            ('The Godfather Part II', 'https://image.tmdb.org/t/p/w500/8a1lJs7mFyGhGhZZDT1azJUoQiZ.jpg', 'Francis Ford Coppola', 'Crime', 1974, 9.0, 'The story of the Corleone family continues.', NULL, 202, 'English', 'USA'),
            ('Goodfellas', 'https://image.tmdb.org/t/p/w500/9OkCLM73MIU2CrKZbqiT8Ln1wY2.jpg', 'Martin Scorsese', 'Crime', 1990, 8.7, 'A man becomes involved in organized crime.', NULL, 145, 'English', 'USA'),
            ('The Departed', 'https://image.tmdb.org/t/p/w500/nT97ifVT2J1yMQmeq20Qblg61T.jpg', 'Martin Scorsese', 'Crime', 2006, 8.5, 'An undercover police officer infiltrates a criminal organization.', NULL, 151, 'English', 'USA'),
            ('The Wolf of Wall Street', 'https://image.tmdb.org/t/p/w500/kW9LmvYHAaS9iA0tHmZVq8hQYoq.jpg', 'Martin Scorsese', 'Crime', 2013, 8.2, 'A stockbroker builds a powerful financial empire.', NULL, 180, 'English', 'USA'),
            ('Scarface', 'https://image.tmdb.org/t/p/w500/iQ5ztdjvteGeboxtmRdXEChJOHh.jpg', 'Brian De Palma', 'Crime', 1983, 8.3, 'A Cuban immigrant rises through the criminal world.', NULL, 170, 'English', 'USA'),
            ('The Irishman', 'https://image.tmdb.org/t/p/w500/mbm8k3GFhXS0ROd9AD1gqYbIFbM.jpg', 'Martin Scorsese', 'Crime', 2019, 7.8, 'A former hitman remembers his life in organized crime.', NULL, 209, 'English', 'USA'),
            ('Catch Me If You Can', 'https://image.tmdb.org/t/p/w500/ctjEj2xM32OvBXCq8zAdK3ZrsAj.jpg', 'Steven Spielberg', 'Crime', 2002, 8.1, 'A young con artist avoids the FBI for years.', NULL, 141, 'English', 'USA'),
            ('American Gangster', 'https://image.tmdb.org/t/p/w500/sX9idXDqRUxE5ffww3n3RV5gL55.jpg', 'Ridley Scott', 'Crime', 2007, 7.8, 'A criminal builds a powerful drug empire.', NULL, 157, 'English', 'USA'),
            ('The Gentlemen', 'https://image.tmdb.org/t/p/w500/jtrhTYB7xSrJxR1vusu99nvnZ1g.jpg', 'Guy Ritchie', 'Crime', 2019, 7.8, 'A businessman tries to sell his criminal empire.', NULL, 113, 'English', 'UK'),
            ('Titanic', 'https://image.tmdb.org/t/p/w500/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg', 'James Cameron', 'Romance', 1997, 7.9, 'A young couple falls in love aboard a famous ocean liner.', NULL, 195, 'English', 'USA'),
            ('The Notebook', 'https://image.tmdb.org/t/p/w500/rNzQyW4f8B8cQeg7Dgj3n6eT5k9.jpg', 'Nick Cassavetes', 'Romance', 2004, 7.8, 'Two young people experience a powerful love story.', NULL, 123, 'English', 'USA'),
            ('Pride and Prejudice', 'https://image.tmdb.org/t/p/w500/o8UhmEbWPHmTUxP0lMuCoqNkbB3.jpg', 'Joe Wright', 'Romance', 2005, 7.8, 'Elizabeth and Mr Darcy discover love despite their differences.', NULL, 129, 'English', 'UK'),
            ('La La Land', 'https://image.tmdb.org/t/p/w500/uDO8zWDhfWwoFdKS4fzkUJt0Rf0.jpg', 'Damien Chazelle', 'Romance', 2016, 8.0, 'A musician and an actress fall in love in Los Angeles.', NULL, 128, 'English', 'USA'),
            ('Me Before You', 'https://image.tmdb.org/t/p/w500/oo2Q3T8juOYFh2G1YJ3oSMAfUyq.jpg', 'Thea Sharrock', 'Romance', 2016, 7.4, 'A young woman changes the life of a disabled man.', NULL, 110, 'English', 'UK'),
            ('A Walk to Remember', 'https://image.tmdb.org/t/p/w500/8lUYMvWdHA0Q0k5F76RQCeCBUkA.jpg', 'Adam Shankman', 'Romance', 2002, 7.3, 'Two teenagers discover an unexpected love.', NULL, 101, 'English', 'USA'),
            ('The Fault in Our Stars', 'https://image.tmdb.org/t/p/w500/kcVuktIlrn9SAN1uBmPDnocTQmF.jpg', 'Josh Boone', 'Romance', 2014, 7.7, 'Two teenagers find love while facing difficult circumstances.', NULL, 126, 'English', 'USA'),
            ('Before Sunrise', 'https://image.tmdb.org/t/p/w500/kf1Jb1c2JAOqjuzA3H4oDM263uB.jpg', 'Richard Linklater', 'Romance', 1995, 8.1, 'Two strangers spend one unforgettable night together.', NULL, 101, 'English', 'USA'),
            ('About Time', 'https://image.tmdb.org/t/p/w500/ls6zswrOZVhCXQBh96DlbnLBajM.jpg', 'Richard Curtis', 'Romance', 2013, 7.8, 'A young man discovers he can travel through time.', NULL, 123, 'English', 'UK'),
            ('The Vow', 'https://image.tmdb.org/t/p/w500/y5GUXzTvt7kSQbdQrSvbYNoa8HB.jpg', 'Michael Sucsy', 'Romance', 2012, 6.8, 'A husband tries to rebuild his relationship after an accident.', NULL, 104, 'English', 'USA'),
            ('The Lion King', 'https://image.tmdb.org/t/p/w500/sKCr78MXSLixwmZ8DyJLrpMsd15.jpg', 'Roger Allers', 'Animation', 1994, 8.5, 'A young lion learns to become king.', NULL, 88, 'English', 'USA'),
            ('Spirited Away', 'https://image.tmdb.org/t/p/w500/jUo8cNmU400WtZiJss45HNXlQ2e.jpg', 'Hayao Miyazaki', 'Animation', 2001, 8.6, 'A young girl enters a mysterious spirit world.', NULL, 125, 'Japanese', 'Japan'),
            ('Coco', 'https://image.tmdb.org/t/p/w500/6Ryitt95xrO8KXuqRGm1fUuNwqF.jpg', 'Lee Unkrich', 'Animation', 2017, 8.4, 'A young boy discovers his familys musical history.', NULL, 105, 'English', 'USA'),
            ('WALL-E', 'https://image.tmdb.org/t/p/w500/hbhFnRzzg6ZDmm8YAmxBnQpQIPh.jpg', 'Andrew Stanton', 'Animation', 2008, 8.4, 'A small robot discovers love on an abandoned Earth.', NULL, 98, 'English', 'USA'),
            ('Up', 'https://image.tmdb.org/t/p/w500/mFvoEwSfLqbcWwFsDjQebn9bzFe.jpg', 'Pete Docter', 'Animation', 2009, 8.3, 'An old man travels to South America in a flying house.', NULL, 96, 'English', 'USA'),
            ('Inside Out', 'https://image.tmdb.org/t/p/w500/2H1TmgdfNtsKlU9jKdeNyYL5y8T.jpg', 'Pete Docter', 'Animation', 2015, 8.1, 'Five emotions help a young girl understand her feelings.', NULL, 95, 'English', 'USA'),
            ('Finding Nemo', 'https://image.tmdb.org/t/p/w500/eHuGQ10FUzK1mdOY69wF5pGgEf5.jpg', 'Andrew Stanton', 'Animation', 2003, 8.2, 'A father searches the ocean for his missing son.', NULL, 100, 'English', 'USA'),
            ('Ratatouille', 'https://image.tmdb.org/t/p/w500/t3vaWRPSf6WjDSamIkKDs1iQWna.jpg', 'Brad Bird', 'Animation', 2007, 8.1, 'A rat dreams of becoming a chef in Paris.', NULL, 111, 'English', 'USA'),
            ('How to Train Your Dragon', 'https://image.tmdb.org/t/p/w500/ygGmAO60t8GyqUo9xYeYxSZAR3b.jpg', 'Chris Sanders', 'Animation', 2010, 8.1, 'A young Viking befriends a dragon.', NULL, 98, 'English', 'USA'),
            ('Zootopia', 'https://image.tmdb.org/t/p/w500/hlK0e0wAQ3VLuJcsfIYPvb4JVud.jpg', 'Byron Howard', 'Animation', 2016, 8.0, 'A rabbit police officer solves a mysterious case.', NULL, 108, 'English', 'USA'),
            ('Մենք ենք մեր սարերը', 'https://thumb.wikimedia.org/wikipedia/ru/thumb/e/ed/%D0%9C%D1%8B_%D0%B8_%D0%BD%D0%B0%D1%88%D0%B8_%D0%B3%D0%BE%D1%80%D1%8B.jpg/330px-%D0%9C%D1%8B_%D0%B8_%D0%BD%D0%B0%D1%88%D0%B8_%D0%B3%D0%BE%D1%80%D1%8B.jpg', 'Հենրիկ Մալյան', 'Drama', 1969, 8.5, 'Հայկական դասական ֆիլմ՝ գյուղական կյանքի և մարդկային արժեքների մասին։', NULL, 85, 'Armenian', 'Armenia'),
            ('Տղամարդիկ', 'https://image.tmdb.org/t/p/w500/fAdkAKLswx55hdBhI9mb4C7iqyn.jpg', 'Էդմոնդ Քեոսայան', 'Comedy', 1972, 8.4, 'Չորս ընկերների և նրանց արկածների մասին հայկական կատակերգություն։', NULL, 85, 'Armenian', 'Armenia'),
            ('Հարսնացուն հյուսիսից', 'https://image.tmdb.org/t/p/w500/uHDajJWikZjy7oVHNl7C24eiZOR.jpg', 'Ներսես Հովհաննիսյան', 'Comedy', 1975, 8.2, 'Հայկական կատակերգություն սիրո և ընտանեկան հարաբերությունների մասին։', NULL, 90, 'Armenian', 'Armenia'),
            ('Կտոր մը երկինք', 'https://upload.wikimedia.org/wikipedia/hy/d/d7/%D4%BF%D5%BF%D5%B8%D6%80_%D5%B4%D5%A8_%D5%A5%D6%80%D5%AF%D5%AB%D5%B6%D6%84.jpg', 'Հենրիկ Մալյան', 'Drama', 1980, 8.1, 'Պոետիկ պատմություն սիրո և մարդկային զգացմունքների մասին։', NULL, 89, 'Armenian', 'Armenia'),
            ('Մեր մանկության տանգոն', 'https://upload.wikimedia.org/wikipedia/hy/9/9e/%D5%84%D5%A5%D6%80_%D5%B4%D5%A1%D5%B6%D5%AF%D5%B8%D6%82%D5%A9%D5%B5%D5%A1%D5%B6_%D5%BF%D5%A1%D5%B6%D5%A3%D5%B8%D5%B6.png', 'Ալբերտ Մկրտչյան', 'Drama', 1985, 8.3, 'Ընտանիքի և մանկության հիշողությունների մասին հուզիչ պատմություն։', NULL, 89, 'Armenian', 'Armenia'),
            ('Խաթաբալա', 'https://thumb.wikimedia.org/wikipedia/hy/thumb/1/1d/%D4%BD%D5%A1%D5%A9%D5%A1%D5%A2%D5%A1%D5%AC%D5%A1_%28%D6%86%D5%AB%D5%AC%D5%B4%29.jpg/330px-%D4%BD%D5%A1%D5%A9%D5%A1%D5%A2%D5%A1%D5%AC%D5%A1_%28%D6%86%D5%AB%D5%AC%D5%B4%29.jpg', 'Յուրի Երզնկյան', 'Comedy', 1971, 7.9, 'Հայկական դասական կատակերգություն՝ մարդկանց հարաբերությունների մասին։', NULL, 85, 'Armenian', 'Armenia'),
            ('Կարինե', 'https://upload.wikimedia.org/wikipedia/ru/a/ad/%D0%9A%D0%B0%D1%80%D0%B8%D0%BD%D1%8D_%28%D1%84%D0%B8%D0%AC%D0%BC%29_%D0%BF%D0%BB%D0%B0%D0%BA%D0%B0%D1%82.jpg', 'Արամաշոտ Պապայան', 'Comedy', 1969, 7.8, 'Հայկական երաժշտական կատակերգություն։', NULL, 90, 'Armenian', 'Armenia'),
            ('Բարև, ես եմ', 'https://image.tmdb.org/t/p/w500/r0urTYOxdL0SnV5KUrrQ38Fsalu.jpg', 'Ֆրունզե Դովլաթյան', 'Drama', 1966, 8.0, 'Գիտնականի կյանքի, սիրո և մարդկային հարաբերությունների մասին ֆիլմ։', NULL, 137, 'Armenian', 'Armenia'),
            ('The Hunger Games', 'https://image.tmdb.org/t/p/w500/apa5G43Hha7kH7wJG0gkkHT7FA9.jpg', 'Gary Ross', 'Adventure', 2012, 7.2, 'Katniss enters a deadly competition in a dystopian world.', NULL, 142, 'English', 'USA'),
            ('The Hunger Games Catching Fire', 'https://image.tmdb.org/t/p/w500/vrQHDXjVmbYzadOXQ0UaObunoy2.jpg', 'Francis Lawrence', 'Adventure', 2013, 7.5, 'Katniss returns to face another dangerous competition.', NULL, 146, 'English', 'USA'),
            ('The Maze Runner', 'https://image.tmdb.org/t/p/w500/ode14q7WtDugFDp78fo9lCsmay9.jpg', 'Wes Ball', 'Adventure', 2014, 6.8, 'A young man wakes up inside a mysterious maze.', NULL, 113, 'English', 'USA'),
            ('Maze Runner The Scorch Trials', 'https://image.tmdb.org/t/p/w500/mYw7ZyejqSCPFlrT2jHZOESZDU3.jpg', 'Wes Ball', 'Adventure', 2015, 6.3, 'The survivors escape the maze and face a dangerous world.', NULL, 131, 'English', 'USA'),
            ('Maze Runner The Death Cure', 'https://image.tmdb.org/t/p/w500/s8K0US4tUEoOrQ1LDh0eppuwGDx.jpg', 'Wes Ball', 'Adventure', 2018, 6.3, 'Thomas and his friends attempt to find a cure.', NULL, 143, 'English', 'USA'),
            ('Divergent', 'https://image.tmdb.org/t/p/w500/aNh4Q3iuPKDMPi2SL7GgOpiLukX.jpg', 'Neil Burger', 'Adventure', 2014, 6.6, 'A young woman discovers she does not fit into society.', NULL, 139, 'English', 'USA'),
            ('The Twilight Saga New Moon', 'https://image.tmdb.org/t/p/w500/k2qTooPlHffgNABNWxeJdGMglPK.jpg', 'Chris Weitz', 'Fantasy', 2009, 4.8, 'Bella faces difficult choices between love and danger.', NULL, 130, 'English', 'USA'),
            ('The Chronicles of Narnia Prince Caspian', 'https://image.tmdb.org/t/p/w500/qxz3WIyjZiSKUhaTIEJ3c1GcC9z.jpg', 'Andrew Adamson', 'Fantasy', 2008, 6.5, 'The Pevensie children return to the magical world of Narnia.', NULL, 150, 'English', 'USA'),
            ('Spider-Man No Way Home', 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg', 'Jon Watts', 'Action', 2021, 8.2, 'Spider-Man faces enemies from different universes.', NULL, 148, 'English', 'USA'),
            ('Avengers Endgame', 'https://image.tmdb.org/t/p/w500/jtDv3lCnST0fZRvdYFwR5CVwK2x.jpg', 'Anthony Russo', 'Action', 2019, 8.4, 'The Avengers unite for their final battle against Thanos.', NULL, 181, 'English', 'USA')
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE movie');
    }
}
