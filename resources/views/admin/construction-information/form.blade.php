@php($v = $item ?? null)
<div class="form-row">
    <div class="form-group col-md-6"><label>Name</label><input name="name" class="form-control" value="{{ old('name', $v->name ?? '') }}" required></div>
    <div class="form-group col-md-6"><label>Code</label><input name="code" class="form-control" value="{{ old('code', $v->code ?? '') }}"></div>
</div>
<div class="form-group"><label>Description</label><textarea name="description" class="form-control">{{ old('description', $v->description ?? '') }}</textarea></div>
@endphp