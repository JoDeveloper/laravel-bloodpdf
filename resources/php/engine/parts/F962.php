<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F962 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI328U($l0);
$t1 = F964::run($t0);
$t2 = __loadI328U($l0 + 1);
$t3 = F964::run($t2);
$t4 = __loadI328U($l0 + 2);
$t5 = F964::run($t4);
return (($t1 * (0.2126)) + ($t3 * (0.7152))) + ($t5 * (0.0722));
}
}
