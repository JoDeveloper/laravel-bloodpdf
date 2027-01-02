<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F348 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
namespace\__fill($__bloodpdfEngineM, ($l5 + 440) & 0xFFFFFFFF, 0, 117);
namespace\__fill($__bloodpdfEngineM, ($l5 + 280) & 0xFFFFFFFF, 0, 129);
$l7 = (namespace\__loadI64($l1 + 104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B11; }
$t2 = namespace\__loadI32($l1 + 96);
namespace\__copy($__bloodpdfEngineM, $l5, ($t2 + $l6) & 0xFFFFFFFF, 80);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 80) & 0xFFFFFFFF;
F2153::run($l5);
F1009::run(($l5 + 280) & 0xFFFFFFFF, $l5);
continue 1;
}
B11:
$l6 = 0;
if ((((namespace\__loadI328U($l4 + 462)) !== 1))) { goto B26; }
$l6 = ($l5 + 112) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l6, $l1, 168);
F371::run($l6);
$l6 = 1;
B26:
namespace\__storeI328($l5 + 104, $l6);
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l1 + 120)));
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l1 + 128)));
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l1 + 136)));
F2340::run(($l5 + 80) & 0xFFFFFFFF);
F474::run(($l0 + 464) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l0 + 1480) & 0xFFFFFFFF, 0, 1024);
namespace\__fill($__bloodpdfEngineM, ($l0 + 2560) & 0xFFFFFFFF, 0, 48);
$l6 = ((F265::run(64, 4, 1528626341)) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, $l6, 255, 256);
namespace\__store24($l0 + 2608, 64, 64, $l6);
namespace\__storeI64($l0 + 2504, 0);
namespace\__storeI328($l0 + 1056, 0);
namespace\__storeI64($l0 + 2512, 0);
namespace\__storeI64($l0 + 2520, 0);
namespace\__storeI328($l0 + 2528, 0);
namespace\__fill($__bloodpdfEngineM, ($l0 + 2632) & 0xFFFFFFFF, 0, 432);
namespace\__copy($__bloodpdfEngineM, ($l0 + 776) & 0xFFFFFFFF, ($l5 + 280) & 0xFFFFFFFF, 280);
namespace\__storeI64($l0 + 3096, 4294967295);
namespace\__copy($__bloodpdfEngineM, $l0, $l4, 464);
namespace\__copy($__bloodpdfEngineM, ($l0 + 1304) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, 176);
namespace\__storeF64($l0 + 3088, $l3);
namespace\__storeF64($l0 + 3080, $l2);
namespace\__storeI64($l0 + 3072, 4624971637328130867);
namespace\__storeI64($l0 + 3064, 4622945017495814144);
namespace\__storeI64($l0 + 2552, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l0 + 2544, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l0 + 2536, (namespace\__loadI64($l5 + 80)));
$__bloodpdfEngineG0 = ($l5 + 560) & 0xFFFFFFFF;
}
}
