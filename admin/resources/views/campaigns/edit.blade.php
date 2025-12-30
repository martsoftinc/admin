@extends('layout')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Campaign</h1>
        <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Campaigns
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Campaign Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('campaigns.update', $campaign) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="campaign_name">Campaign Name</label>
                            <input type="text" class="form-control" id="campaign_name" 
                                   name="campaign_name" value="{{ old('campaign_name', $campaign->campaign_name) }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ $campaign->status == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="daily_budget">Daily Budget ($)</label>
                            <input type="number" step="0.01" class="form-control" id="daily_budget" 
                                   name="daily_budget" value="{{ old('daily_budget', $campaign->daily_budget) }}">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="cpc">CPC ($)</label>
                            <input type="number" step="0.01" class="form-control" id="cpc" 
                                   name="cpc" value="{{ old('cpc', $campaign->cpc) }}">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="form-control" id="end_date" 
                                   name="end_date" value="{{ old('end_date', $campaign->end_date) }}">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="landing_page">Landing Page URL</label>
                    <input type="url" class="form-control" id="landing_page" 
                           name="landing_page" value="{{ old('landing_page', $campaign->landing_page) }}">
                </div>
                
                <div class="form-group">
                    <label for="final_url">Final URL</label>
                    <input type="url" class="form-control" id="final_url" 
                           name="final_url" value="{{ old('final_url', $campaign->final_url) }}">
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gender">Gender Targeting</label>
                            <select class="form-control" id="gender" name="gender">
                                <option value="">All</option>
                                <option value="male" {{ $campaign->gender == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ $campaign->gender == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="age_group">Age Group</label>
                            <input type="text" class="form-control" id="age_group" 
                                   name="age_group" value="{{ old('age_group', $campaign->age_group) }}" 
                                   placeholder="e.g., 18-35, 25-45">
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Campaign</button>
                <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection