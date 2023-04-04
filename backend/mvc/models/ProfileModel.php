<?php

namespace Models;

class ProfileModel extends Model {
    public final function applyChanges(array $userChangesData): void
    {
        $userID = $userChangesData['id'];
        $new_user_name = $userChangesData['name'];
        $new_user_surname = $userChangesData['surname'];

        if (!$this->validator->profileDataValidate($new_user_name, $new_user_surname)) {
            $this->sessions->set('change_data_failed', $this->validator->getProfileFailedData());
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->dbCommands->usersCommands->updateUserFullnameByUserID($userID, $new_user_name, $new_user_surname);

        $this->sessions->changeUserData($new_user_name, $new_user_surname);
        $this->sessions->set('change_data_successful', 'Данные были изменены');
        redirect($_SERVER['REQUEST_URI']);
    }
}
