<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidEmail implements Rule
{
    protected $message = 'Please enter a valid email address (e.g. name@gmail.com).';

    /**
     * Validate strict RFC syntax, realistic domain structure, and live DNS records outside unit tests.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (!is_string($value)) {
            return false;
        }

        $email = strtolower(trim($value));
        if ($email === '' || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return false;
        }

        [$local, $domain] = $parts;
        if ($local === '' || $domain === '' || strpos($domain, '..') !== false) {
            return false;
        }

        // Domain must have valid labels and a realistic 2-10 character alphabetic TLD
        if (!preg_match('/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+([a-z]{2,10})$/i', $domain, $m)) {
            return false;
        }

        $tld = strtolower($m[1]);
        if (strlen($tld) === 2) {
            $validTwoLetterTlds = ' ac ad ae af ag ai al am ao aq ar as at au aw ax az ba bb bd be bf bg bh bi bj bm bn bo br bs bt bv bw by bz ca cc cd cf cg ch ci ck cl cm cn co cr cu cv cw cx cy cz de dj dk dm do dz ec ee eg er es et eu fi fj fk fm fo fr ga gb gd ge gf gg gh gi gl gm gn gp gq gr gs gt gu gw gy hk hm hn hr ht hu id ie il im in io iq ir is it je jm jo jp ke kg kh ki km kn kp kr kw ky kz la lb lc li lk lr ls lt lu lv ly ma mc md me mg mh mk ml mm mn mo mp mq mr ms mt mu mv mw mx my mz na nc ne nf ng ni nl no np nr nu nz om pa pe pf pg ph pk pl pm pn pr ps pt pw py qa re ro rs ru rw sa sb sc sd se sg sh si sj sk sl sm sn so sr ss st su sv sx sy sz tc td tf tg th tj tk tl tm tn to tr tt tv tw tz ua ug uk us uy uz va vc ve vg vi vn vu wf ws ye yt za zm zw ';
            if (strpos($validTwoLetterTlds, ' ' . $tld . ' ') === false) {
                $this->message = 'Please enter a valid email address with a real domain extension.';
                return false;
            }
        }

        // Reject spoofed webmail lookalikes with stray extra short TLDs like gmail.yt.he
        if (preg_match('/^(gmail|yahoo|outlook|hotmail|icloud|protonmail)\.[a-z]{2,4}\.[a-z]{2,4}$/i', $domain)) {
            $this->message = 'Please check the email domain spelling (e.g. gmail.com, yahoo.com).';
            return false;
        }

        // During live browser/HTTP usage, verify the email domain actually resolves (blocks @rr5y.vv, @gmail.yt.he, etc.)
        if (!app()->runningUnitTests() && function_exists('checkdnsrr')) {
            $hasDns = @checkdnsrr($domain, 'MX') || @checkdnsrr($domain, 'A') || @checkdnsrr($domain, 'AAAA');
            if (!$hasDns) {
                $this->message = 'This email domain does not appear to accept mail. Please enter a valid email address.';
                return false;
            }
        }

        return true;
    }

    public function message()
    {
        return $this->message;
    }
}
