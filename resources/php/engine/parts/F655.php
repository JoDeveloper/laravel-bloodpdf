<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F655 {
public static function run($l0) {
$l1 = 0.0;
$t0 = F1217::run($l0 * (128.0));
$l0 = $t0;
$l1 = (($l0 > (255.0))) ? (255.0) : $l0;
return (($l0 < (0.0))) ? 0 : ((($l1 != $l1)) ? 0 : (__sat_u32((__fmin((__fmax($l1, (0.0))), (255.0))))));
}
}
