export type CategoriaPokemon = 'Carta Suelta' | 'Sobre' | 'Caja de Sobres' | 'Elite Trainer Box' | 'Lata / Colección' | 'Accesorio';
export type EstadoPokemon = 'Nuevo / Sellado' | 'Near Mint' | 'Lightly Played' | 'Moderately Played' | 'Graded PSA 10';
export type IdiomaPokemon = 'Español' | 'Inglés' | 'Japonés';

// mismos nombres que las columnas de la tabla productos (asi llegan del json de PHP)
export class Pokemon {
  id_producto: number = -1;
  sku?: string;
  nombre?: string;
  categoria?: CategoriaPokemon;
  expansion?: string | null;
  rareza?: string | null;
  estado?: EstadoPokemon;
  idioma?: IdiomaPokemon;
  precio?: number | string; // DECIMAL llega como texto desde PHP
  stock?: number | string;
  fecha_agregado?: Date | string;
}
