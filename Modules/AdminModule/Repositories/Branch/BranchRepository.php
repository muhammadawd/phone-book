<?php


namespace Modules\AdminModule\Repositories\Branch;


use Modules\AdminModule\Entities\Branch;

class BranchRepository
{
    use BranchHelper;

    private $branchModel;

    public function __construct()
    {
        $this->branchModel = new Branch();
    }

    public function all($request_data)
    {
        $branches = [];
        try {
            $branchesBuilder = $this->branchModel->latest();
            $this->filter($branchesBuilder,$request_data);
            return  getCaseCollection($branchesBuilder,$request_data);

        }catch (\Exception $exception){
            return  $branches;
        }
    }

    public function create(array $data)
    {

        return $this->branchModel->create($data);
    }

    public function find($id)
    {
        return $this->branchModel->whereId($id)->first();
    }

    public function findByIds($ids)
    {
        return $this->branchModel->whereIn('id',$ids)->get();
    }

    public function update(array $data)
    {
        $branch = $this->branchModel->find($data['id'] ?? null);

        if (!$branch)return;

        $branch->update($data);

        return $branch->fresh();
    }

    public function delete($ids)
    {
        $items = $this->branchModel->whereIn('id',$ids)->get();
        foreach ($items as $item){
            $item->delete();
        }

    }

}
