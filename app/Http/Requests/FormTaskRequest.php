<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\LimitPendingTasks;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class FormTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:99',
            'description' => 'nullable|string',
            'user_id' => ['required', 'exists:users,id', new LimitPendingTasks()],
            'company_id' => 'required|exists:companies,id',
            'is_completed' => 'sometimes|boolean',
            'start_at' => 'nullable|date',
            'expired_at' => 'nullable|date|after_or_equal:start_at',
        ];
    }

    // aunque no sea necesario me gusta definir los mensajes personalizados
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la tarea es obligatorio.',
            'name.max' => 'El nombre no puede tener más de 99 caracteres.',
            'description.string' => 'La descripción debe ser texto.',
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'company_id.required' => 'La compañía es obligatoria.',
            'company_id.exists' => 'La compañía seleccionada no existe.',
            'is_completed.boolean' => 'El campo finalizacion debe ser verdadero o falso.',
            'start_at.date' => 'La fecha de inicio no es válida.',
            'expired_at.date' => 'La fecha de expiración no es válida.',
            'expired_at.after_or_equal' => 'La fecha de expiración debe ser igual o posterior a la fecha de inicio.',
        ];
    }

    // funcion para manejar la respuesta en caso de error de validacion y devolver un json con los errores
    // ya que segun la prueba tecnica se debe trabajar como una API 
    protected function failedValidation(Validator $validator): void
    {
        $response = response()->json([
            'message' => 'Error de validacion',
            'errors' => $validator->errors(),
        ], 422);

        throw new HttpResponseException($response);
    }
   
}
