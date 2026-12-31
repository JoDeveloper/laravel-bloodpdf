<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F736 {
public static function run($l0, $l1) {
$l2 = 0.0;
$t0 = F1217::run(__fdiv((((float)__s32((__s16_32($l0 & 65535)))) * (1000.0)), ((float)($l1 & 65535))));
$l2 = $t0;
return (($l2 != $l2)) ? 0 : (__sat_s32((__fmin((__fmax($l2, (-32768.0))), (32767.0)))));
}
}
