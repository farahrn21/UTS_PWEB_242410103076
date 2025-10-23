@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <h2 class="h4 fw-bold mb-0">
                    <i class="bi bi-person-circle me-2" style="color: var(--bs-primary);"></i>
                    Profil Mahasiswa
                </h2>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item profile-list-item">
                            <span class="icon-label">
                                <i class="bi bi-person-vcard-fill"></i> Username
                            </span>
                            <span class="data-value">{{ $username }}</span>
                        </li>

                        <li class="list-group-item profile-list-item">
                            <span class="icon-label">
                                <i class="bi bi-person-badge"></i> NIM
                            </span>
                            <span class="data-value">{{ $nim }}</span>
                        </li>

                        <li class="list-group-item profile-list-item">
                            <span class="icon-label">
                                <i class="bi bi-mortarboard-fill"></i> Program Studi
                            </span>
                            <span class="data-value">{{ $prodi }}</span>
                        </li>

                        <li class="list-group-item profile-list-item">
                            <span class="icon-label">
                                <i class="bi bi-building-fill"></i> Fakultas
                            </span>
                            <span class="data-value">Ilmu Komputer</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
