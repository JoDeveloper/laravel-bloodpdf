<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2307 {
public static function run($l0) {
$t0 = F375::run(($l0 * (255.0)) + (0.5), 0.0, 255.0);
$l0 = \floor($t0);
return (($l0 != $l0)) ? 0 : (__sat_u32((__fmin((__fmax($l0, (0.0))), (255.0)))));
}
}
