<?php

namespace Models;

class FeedbackModel extends Model
{
    private array $themes = [
        'mistake' => 'Опечатка или ошибка на сайте',
        'feedback' => 'Связь с автором',
        'other' => 'Другое',
    ];

    final public function sendFeedback(array $userFeedbackData): void
    {
        $selectedTheme = $this->themes[$userFeedbackData['theme']];
        $feedback = $userFeedbackData['feedback'];

        if (!$this->isUserEmailVerified()) {
            $this->sessions->set(
                'feedback_failed',
                'Вы можете написать нам через форму обратной связи только зарегистрировавшись на сайте
                и подтвердив ваш адрес электронной почты'
            );
            redirect();
        }

        if (empty($selectedTheme) || $this->validator->maxLength($feedback, 20)) {
            $this->sessions->set(
                'feedback_failed',
                'Сообщение должно содержать не меньше 20 символов. Не забудьте выбрать подходящую тему'
            );
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->mail->sendFeedbackMessage(SMTP_ADDRESS, $selectedTheme, $feedback);

        $this->sessions->set(
            'feedback_successful',
            'Ваше сообщение отправлено, пожалуйста, ожидайте ответа'
        );
        redirect();
    }

    private function isUserEmailVerified(): bool
    {
        return $this->sessions->get('email_confirmed') !== '';
    }
}
