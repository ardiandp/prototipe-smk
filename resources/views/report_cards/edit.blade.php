@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit me-2"></i> Edit NilaiRaport</h4>
                </div>
                <div class="card-body">
                    <p>NilaiRaport untuk {{ $reportCard->student->full_name }} sudah <span class="badge bg-{{ $reportCard->status == 'published' ? 'success' : 'info' }}">{{ ucfirst($reportCard->status) }}</span>.</p>
                    @if($reportCard->status === 'draft')
                    <form action="{{ route('report_cards.update', $reportCard->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Diterbitkan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('report_cards.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                    @else
                    <p>NilaiRaport sudah diterbitkan dan tidak bisa diedit. <a href="{{ route('report_cards.index') }}">Kembali daftar raport</a>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection