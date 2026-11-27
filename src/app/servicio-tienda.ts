import { HttpClient } from '@angular/common/http';
import { inject, Service } from '@angular/core';
import { Observable } from 'rxjs';
import { Pokemon } from './model/pokemon';

@Service()
export class ServicioTienda {

    ruta_server_local = "/server/"
    ruta_server_hosting = "/tienda-angular-php/server/"
    ruta_server = this.ruta_server_local // cambiar a ruta_server_hosting para subir al hosting
    private http = inject(HttpClient);

    obtenerPokemons():Observable<Pokemon[]>{
        return this.http.get<Pokemon[]>(this.ruta_server + "rest/obtener-pokemons.php")
    }

    agregarPokemonCarrito(id: number):Observable<string> {
        return this.http.get<string>(this.ruta_server + "rest/agregar-pokemon-carrito.php?idPokemon="+id)
    }

}
