<?php

namespace Tests\Unit;

use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Models\Otp;
use App\Services\OtpService;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class OtpFormatTest extends TestCase
{
    public function test_generator_always_returns_six_uppercase_letters_and_digits(): void
    {
        $service = (new \ReflectionClass(OtpService::class))->newInstanceWithoutConstructor();
        $method = new \ReflectionMethod(OtpService::class, 'generateCode');
        $values = [];
        for ($i = 0; $i < 1000; $i++) {
            $code = $method->invoke($service);
            $this->assertMatchesRegularExpression(Otp::CODE_PATTERN, $code);
            $values[] = $code;
        }
        $this->assertGreaterThan(900, count(array_unique($values)));
    }

    public function test_request_normalizes_lowercase_and_whitespace(): void
    {
        $request = VerifyOtpRequest::create('/', 'POST', [
            'identifier' => 'USER@example.test', 'type' => 'login', 'code' => ' ab 12 c3 ',
        ]);
        (new \ReflectionMethod($request, 'prepareForValidation'))->invoke($request);
        $this->assertSame('AB12C3', $request->input('code'));
        $this->assertTrue(Validator::make($request->all(), $request->rules())->passes());
    }

    public function test_old_numeric_codes_symbols_and_array_payloads_are_rejected(): void
    {
        foreach (['1234', '123456', 'ABCDEF', 'AB12C34', 'AB12C!', ['AB12C3']] as $code) {
            $request = VerifyOtpRequest::create('/', 'POST', [
                'identifier' => 'user@example.test', 'type' => 'login', 'code' => $code,
            ]);
            (new \ReflectionMethod($request, 'prepareForValidation'))->invoke($request);
            $this->assertTrue(Validator::make($request->all(), $request->rules())->fails());
        }
    }
}
