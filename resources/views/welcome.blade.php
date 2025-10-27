{{-- @extends('layouts.app')
@section('content') --}}
@extends('layout.menu')
@section('content')

    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Microfinances</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nom</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Prenom</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Adresse</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                 @foreach($microfinances as $microfinance)
                  <tbody>
                    <tr>
                      <td>
                        <div class="d-flex px-2 py-1">
                          <div class="d-flex flex-column justify-content-center">
                            {{ $microfinance->nom }}
                          </div>
                        </div>
                      </td>
                      <td>
                        {{ $microfinance->adresse }}
                      </td>
                      <td class="align-middle text-center text-sm">
                        {{ $microfinance->contact }}
                      </td>

                      <td class="align-middle">
                        <a href="{{ route('microfinances.edit', $microfinance->id) }}" class="btn btn-sm btn-warning">Modifier</a>

                        <form action="{{ route('microfinances.destroy', $microfinance->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette microfinance ?')">Supprimer</button>
                        </form>
                      </td>
                    </tr>
                     @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>


    </div>




@endsection
