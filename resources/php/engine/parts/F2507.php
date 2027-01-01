<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2507 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$t0 = __loadI328U($l0 + 64);
$t1 = __loadF64((($l0 + (($t0) ? 24 : 16)) & 0xFFFFFFFF));
$t2 = __loadI64($l0 + 32);
$l1 = $t2;
$t3 = __loadI328U($l0 + 67);
return __fdiv($t1, (__u64tof((__sub64($l1, ((((int)(__ltu64(1, $l1))) & ($t3 ^ 1))))))));
}
}
