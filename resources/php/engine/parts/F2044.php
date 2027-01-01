<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2044 {
public static function run($l0) {
do {
$t0 = (((int)(($l0 <= (0.0)))) === 0);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = (((int)(($l0 >= (255.0)))) === 0);
if ($t1) { break 1; }
$s0 = 255;
return $s0;
} while (false);
$t2 = F1251::run($l0);
$l0 = $t2;
return (($l0 != $l0)) ? 0 : (__sat_u32((__fmin((__fmax($l0, (0.0))), (255.0)))));
}
}
