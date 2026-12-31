<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1024 {
public static function run($l0) {
$t0 = (($l0 < (0.0))) ? (-0.5) : (0.5);
$l0 = $l0 * (100.0);
$l0 = \floor(($t0 + ((($l0 < (-32700.0))) ? (-32700.0) : ((($l0 > (32700.0))) ? (32700.0) : $l0))));
return (($l0 != $l0)) ? 0 : (__sat_s32((__fmin((__fmax($l0, (-32768.0))), (32767.0)))));
}
}
