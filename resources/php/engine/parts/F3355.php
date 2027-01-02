<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3355 {
public static function run($l0) {
$l2 = 0;
$l1 = (namespace\__loadI6432U($l0));
if ((($l1 === 0))) { goto B2; }
if (((($l1 & 1) === 0))) { goto B7; }
namespace\__storeI32($l0, (((F2177::run(0, 240, 1)) & 0xFFFFFFFF)) | 1);
return;
B7:
$l2 = ((F2177::run($l1, 240, 1)) & 0xFFFFFFFF);
namespace\__storeI32($l0, $l2);
namespace\f115(($l2 + 72) & 0xFFFFFFFF);
B2:
}
}
