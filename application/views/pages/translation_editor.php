<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>

<div id="translation-editor-page" class="container-fluid backend-page">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom mb-3 py-2 gap-2">
                <h4 class="text-black-50 mb-0 fw-light">
                    <?= lang('translations') ?>
                </h4>
            </div>

            <div class="mb-3">
                <label class="form-label visually-hidden" for="translation-filter"><?= lang('filter') ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="search" id="translation-filter" class="form-control"
                           placeholder="<?= e(lang('filter')) ?>" autocomplete="off">
                </div>
            </div>

            <style>
                #translation-editor-scroll {
                    max-height: 70vh;
                    overflow: auto;
                }

                #translation-editor-table thead th {
                    position: sticky;
                    top: 0;
                    z-index: 2;
                    background: var(--bs-body-bg);
                    box-shadow: inset 0 -1px 0 var(--bs-border-color);
                }
            </style>

            <div id="translation-editor-scroll" class="table-responsive border rounded">
                <table id="translation-editor-table" class="table table-sm table-bordered table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" style="min-width: 12rem;">Key</th>
                        <th scope="col" style="min-width: 14rem;">English</th>
                        <th scope="col" style="min-width: 14rem;">Russian</th>
                        <th scope="col" style="min-width: 14rem;">Kazakh</th>
                        <th scope="col" style="width: 7rem;" class="text-end"><?= lang('save') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach (vars('translation_rows') as $row): ?>
                        <?php
                        $search_blob = strtolower(
                            $row['key'] . ' ' . $row['english'] . ' ' . $row['russian'] . ' ' . $row['kazakh'],
                        );
                        ?>
                        <tr data-translation-key="<?= e($row['key']) ?>"
                            data-search-text="<?= e($search_blob) ?>">
                            <td class="font-monospace small text-break"><?= e($row['key']) ?></td>
                            <td>
                                <textarea class="form-control form-control-sm js-te-en" rows="2"
                                    <?= vars('can_edit_translations') ? '' : 'readonly disabled' ?>><?= e($row['english']) ?></textarea>
                            </td>
                            <td>
                                <textarea class="form-control form-control-sm js-te-ru" rows="2"
                                    <?= vars('can_edit_translations') ? '' : 'readonly disabled' ?>><?= e($row['russian']) ?></textarea>
                            </td>
                            <td>
                                <textarea class="form-control form-control-sm js-te-kk" rows="2"
                                    <?= vars('can_edit_translations') ? '' : 'readonly disabled' ?>><?= e($row['kazakh']) ?></textarea>
                            </td>
                            <td class="text-end">
                                <?php if (vars('can_edit_translations')): ?>
                                    <button type="button" class="btn btn-sm btn-primary js-te-save-row">
                                        <i class="fas fa-check-square me-1"></i>
                                        <?= lang('save') ?>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php end_section('content'); ?>

<?php section('scripts'); ?>

<script>
    (function ($) {
        'use strict';

        const saveUrl = <?= json_encode(site_url('translation_editor/save')) ?>;
        const successMessage = <?= json_encode(lang('success')) ?>;

        $('#translation-filter').on('input', function () {
            const q = ($(this).val() || '').toLowerCase().trim();

            $('#translation-editor-table tbody tr').each(function () {
                const text = ($(this).data('searchText') || '').toString().toLowerCase();
                $(this).toggle(!q || text.indexOf(q) !== -1);
            });
        });

        $('#translation-editor-table').on('click', '.js-te-save-row', function () {
            const $btn = $(this);
            const $tr = $btn.closest('tr');
            const key = $tr.data('translationKey');

            if (!key) {
                return;
            }

            const csrf = typeof vars === 'function' ? vars('csrf_token') : undefined;

            if (!csrf) {
                return;
            }

            const payloads = [
                {language: 'english', value: $tr.find('.js-te-en').val()},
                {language: 'russian', value: $tr.find('.js-te-ru').val()},
                {language: 'kazakh', value: $tr.find('.js-te-kk').val()},
            ];

            $btn.prop('disabled', true);

            let chain = $.Deferred().resolve();

            payloads.forEach(function (item) {
                chain = chain.then(function () {
                    return $.post(saveUrl, {
                        csrf_token: csrf,
                        language: item.language,
                        key: key,
                        value: item.value,
                    });
                });
            });

            chain
                .done(function () {
                    if (window.App && App.Layouts && App.Layouts.Backend && App.Layouts.Backend.displayNotification) {
                        App.Layouts.Backend.displayNotification(successMessage);
                    }
                })
                .always(function () {
                    $btn.prop('disabled', false);
                });
        });
    })(jQuery);
</script>

<?php end_section('scripts'); ?>
