<?php
namespace App\Services;

use App\Models\{Project, Product, Package};
use Illuminate\Database\QueryException;
use Illuminate\Database\SQLiteDatabaseDoesNotExistException;
use Illuminate\Support\Facades\Log;

class AgencyCatalog
{
    /** Existing admin records take priority over the downloaded public catalog. */
    public function load(string $page): array
    {
        if (!config('agency.live_catalog')) return [];
        $data = [];
        foreach (['projects'=>Project::class, 'products'=>Product::class, 'packages'=>Package::class] as $key=>$model) {
            if ($page !== 'index' && !in_array([$page,$key], [['project','projects'],['software','products'],['packages','packages']])) continue;
            try {
                $query = $model::query()->where('status','active')->latest();
                if ($key === 'projects') {
                    $data['categories'] = $model::where('status','active')->distinct()->pluck('project_category_name');
                    if ($page === 'project' && request()->filled('category')) $query->where('project_category_name', request('category'));
                }
                if ($key === 'packages') {
                    $data['planLabels'] = $model::where('status','active')->distinct()->pluck('label');
                    if ($page === 'packages' && request()->filled('plan')) $query->where('label', request('plan'));
                }
                $data[$key] = in_array($page,['project','packages'])
                    ? $query->paginate(12)->withQueryString()
                    : $query->limit($page === 'index' ? 6 : 60)->get();
                $data[$key.'_from_database'] = $data[$key]->isNotEmpty() || request()->filled($key === 'projects' ? 'category' : 'plan');
            } catch (QueryException | SQLiteDatabaseDoesNotExistException $exception) {
                // A fresh presentation install can use the public catalog before DB setup.
                Log::notice('Agency catalog is using its public snapshot.', ['collection'=>$key, 'sql_state'=>$exception->getCode()]);
            }
        }
        return $data;
    }
}
