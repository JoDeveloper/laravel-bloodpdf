<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F785 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI648U($l1 + 1);
$t1 = __loadI648U($l1);
$t2 = __loadI648U($l1 + 2);
$t3 = __loadI648U($l1 + 3);
return __mul64(((((($t0 << (16 & 63)) | ($t1 << (24 & 63))) | ($t2 << (8 & 63))) | $t3) ^ $l0), 1099511628211);
}
}
