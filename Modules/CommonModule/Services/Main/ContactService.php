<?php


namespace Modules\CommonModule\Services\Main;


use Carbon\Carbon;
use Modules\CommonModule\Entities\Contacts;

class ContactService
{
    use MainServiceHelper;

    private $contactModel;

    public function __construct()
    {
        $this->contactModel = new Contacts();
    }

    public function all($data)
    {
        $items = $this->contactModel->query();
        if ($data['search_name'] ?? null) {
            $search_name = $data['search_name'];
            $search_name_operator = $data['search_name_operator'] ?? null;
            switch ($search_name_operator) {
                case "start_like":
                    $items->where('name', 'like', "$search_name%");
                    break;
                case "end_like":
                    $items->where('name', 'like', "%$search_name");
                    break;
                case "exact":
                    $items->where('name', '=', "$search_name");
                    break;
                default:
                    $items->where('name', 'like', "%$search_name%");
            }
        }
        if ($data['search_phone'] ?? null) {
            $search_phone = $data['search_phone'];
            $search_phone_operator = $data['search_phone_operator'] ?? null;
            switch ($search_phone_operator) {
                case "start_like":
                    $items->where('phone', 'like', "$search_phone%");
                    break;
                case "end_like":
                    $items->where('phone', 'like', "%$search_phone");
                    break;
                case "exact":
                    $items->where('phone', '=', "$search_phone");
                    break;
                default:
                    $items->where('phone', 'like', "%$search_phone%");
            }
        }
        if ($data['country_slug'] ?? null) {
            $items->where('country_slug', $data['country_slug']);
        }
        $items = getCaseCollection($items, $data);
        return return_msg(true, "", $items);
    }

    public function create($data)
    {
        $validation = $this->validationCreateContact($data);
        if ($validation->fails()) {
            return return_msg(false, 'Validation Errors', [
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        $item = $this->contactModel->create($data);
        return return_msg(true, "", $item);
    }

    public function createBulk($data)
    {
        $validation = $this->validationCreateBulkContact($data);
        if ($validation->fails()) {
            return return_msg(false, 'Validation Errors', [
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        $rows = [];
        $file = $data['file'];
        // Open file & read line by line
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ','); // read header row

            while (($i = fgetcsv($handle, 1000, ',')) !== false) {
                $rows[] = [
                    'name' => $i[0] ?? null,
                    'phone' => $i[1] ?? null,
                    'job' => $i[2] ?? null,
                    'address' => $i[3] ?? null,
                    'country_slug' => $data['country_slug'] ?? null,
                    'created_at' => Carbon::now()->toDateTimeString(),
                    'updated_at' => Carbon::now()->toDateTimeString(),
                ];
            }
            fclose($handle);
        }

        $item = $this->contactModel->insert($rows);
        return return_msg(true, "", $item);
    }

    public function find($id)
    {
        $item = $this->contactModel->find($id);
        return return_msg(true, "", $item);
    }


    public function update($data)
    {
        $validation = $this->validationUpdateContact($data);
        if ($validation->fails()) {
            return return_msg(false, 'Validation Errors', [
                'validation_errors' => $validation->getMessageBag()->getMessages(),
            ]);
        }
        $item = $this->contactModel->find($data['id']);
        $item->update($data);
        return return_msg(true, "", $item);
    }

    public function delete($data)
    {
        $item = $this->contactModel->where('id', $data['id'])->delete();
        return return_msg(true, "", $item);
    }

}
