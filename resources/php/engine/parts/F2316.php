<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2316 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 3088));
if ((($l3 === 0))) { goto B7; }
$l4 = ($l1 + 1736) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l4, 128);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 128);
$l4 = (namespace\__loadI32($l0 + 3080));
if ((((namespace\__loadI64($l0 + 3096)) === 0))) { goto B18; }
$l0 = 0;
goto B17;
B18:
namespace\__store24($l2 + 136, 0, $l3, $l4);
F767::run(($l2 + 136) & 0xFFFFFFFF, $l3, $l3, 761359409);
$l4 = (namespace\__loadI32($l2 + 136));
$l3 = (namespace\__loadI64($l2 + 144));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l2 + 152)), $l3, $l4);
$l0 = (int)(($l3 === 0));
B17:
$l5 = ($l4 + 1664) & 0xFFFFFFFF;
namespace\f689($l5);
namespace\__copy($__bloodpdfEngineM, $l5, ($l2 + 8) & 0xFFFFFFFF, 128);
$l5 = ($l1 + 1864) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l5, 128);
namespace\__fill($__bloodpdfEngineM, $l5, 0, 128);
if (($l0)) { goto B6; }
$l0 = ($l4 + 1792) & 0xFFFFFFFF;
namespace\f689($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l0 = ($l1 + 1992) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l0, 128);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 128);
$l0 = ($l4 + 1920) & 0xFFFFFFFF;
namespace\f689($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l0 = ($l1 + 2120) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l0, 128);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 128);
$l0 = ($l4 + 2048) & 0xFFFFFFFF;
namespace\f689($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 128);
$l1 = ($l1 + 2248) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 128);
namespace\__fill($__bloodpdfEngineM, $l1, 0, 128);
$l1 = ($l4 + 2176) & 0xFFFFFFFF;
namespace\f689($l1);
namespace\__copy($__bloodpdfEngineM, $l1, ($l2 + 8) & 0xFFFFFFFF, 128);
B7:
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
return;
B6:
namespace\f48(380679704, 18);
namespace\__trap();
}
}
