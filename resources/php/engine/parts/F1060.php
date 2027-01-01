<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1060 {
public static function run($l0) {
$t0 = namespace\f353($l0 * (100.0), -32700.0, 32700.0);
$l0 = \floor((((($l0 < (0.0))) ? (-0.5) : (0.5)) + $t0));
return (($l0 != $l0)) ? 0 : (namespace\__sat_s32((namespace\__fmin((namespace\__fmax($l0, (-32768.0))), (32767.0)))));
}
}
