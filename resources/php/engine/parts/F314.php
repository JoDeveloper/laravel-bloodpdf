<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F314 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l2 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l1 + 264, __fdiv($t0, (0.75)));
F439::run(($l0 + 2000) & 0xFFFFFFFF);
F441::run(($l0 + 1752) & 0xFFFFFFFF);
__storeI64($l0 + 3032, 0);
__storeI64($l0 + 3024, 0);
__storeI64($l0 + 3080, 0);
__storeI64($l0 + 3088, 0);
__storeI64($l0 + 3096, 0);
__storeI64($l0 + 3056, 0);
__storeF64($l0 + 3048, $l5);
__storeF64($l0 + 3040, $l4);
__storeI64($l0 + 3064, 0);
__storeI64($l0 + 3072, 0);
__storeI64($l0 + 3568, 0);
__fill($__bloodpdfEngineM, ($l0 + 2176) & 0xFFFFFFFF, 0, 512);
__fill($__bloodpdfEngineM, ($l0 + 2784) & 0xFFFFFFFF, 0, 193);
__fill($__bloodpdfEngineM, ($l0 + 3104) & 0xFFFFFFFF, 0, 408);
__storeI328($l0 + 3660, 0);
__storeI32($l0 + 3656, 0);
__storeI64($l0 + 3576, -1);
__storeI32($l0 + 3661, 0);
__storeI64($l0 + 3584, 0);
__storeI64($l0 + 3512, 0);
__storeI32($l0 + 3592, 1);
__copy($__bloodpdfEngineM, ($l0 + 1472) & 0xFFFFFFFF, $l1, 280);
__copy($__bloodpdfEngineM, $l0, $l2, 1472);
__storeF64($l0 + 3528, $l5);
__storeF64($l0 + 3520, $l4);
__copy($__bloodpdfEngineM, ($l0 + 2688) & 0xFFFFFFFF, $l3, 96);
__storeI328($l0 + 3667, 0);
__storeI3216($l0 + 3665, 0);
__storeI32($l0 + 3612, 0);
__storeI64($l0 + 3604, 4294967295);
__storeI32($l0 + 3552, 0);
__storeI64($l0 + 3544, 0);
__storeI64($l0 + 3596, 0);
__storeI64($l0 + 3624, 0);
__storeI64($l0 + 3616, -1);
__storeI64($l0 + 3632, -1);
__storeI64($l0 + 3640, -1);
__storeI64($l0 + 3648, 4294967295);
__storeI64($l0 + 3536, 0);
__storeI32($l0 + 3668, 0);
__storeI32($l0 + 3564, 0);
__storeI64($l0 + 3556, 0);
}
}
