import { Component, signal } from '@angular/core';
import { ServicioTienda } from '../servicio-tienda';
import { Pokemon } from '../model/pokemon';

@Component({
  imports: [],
  selector: 'app-pokemons',
  styleUrl: './pokemons.css',
  templateUrl: './pokemons.html',
})
export class Pokemons {

  pokemons = signal<Pokemon[]>([])

  constructor(private servicioTienda:ServicioTienda){}

  ngOnInit(){
    this.servicioTienda.obtenerPokemons().subscribe( res => this.listarPokemons(res) )
  }

  listarPokemons(res:Pokemon[]):void{
    console.log(res)
    this.pokemons.set(res) //asigna los pokemons recibidos
  }

  agregarAlCarrito(id:number){
    this.servicioTienda.agregarPokemonCarrito(id).subscribe( res => this.respuestaCarrito(res))
  }

  respuestaCarrito(res:string){
    alert(res)
  }

  // si el pokemon no tiene foto en server/imagenes, ponemos la de por defecto
  imagenPorDefecto(evento:Event):void{
    const img = evento.target as HTMLImageElement
    if (!img.src.endsWith("sin-imagen.svg")) img.src = "sin-imagen.svg" // evita bucle si tambien fallara
  }

}
