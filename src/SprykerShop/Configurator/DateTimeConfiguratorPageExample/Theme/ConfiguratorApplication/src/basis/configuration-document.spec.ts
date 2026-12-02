import { describe, expect, it, vi } from 'vitest';
import {
    createConfigurationDocument,
    createConfigurationDocumentSerializer,
    parseConfiguration,
} from './configuration-document';

const BASIS = { schemaVersion: '1.0', defaultLocale: 'en_US', groups: [{ key: 'motor', options: [] }], rules: [] };

describe('configuration detection', () => {
    it('reads a configuration document with the basis, the basis hash and the selection', () => {
        const document = { documentVersion: '1.0', basisHash: 'hash', basis: BASIS, selection: { motor: 'atex' } };

        expect(parseConfiguration(JSON.stringify(document))).toEqual({ kind: 'document', document });
    });

    it('reads a basis', () => {
        expect(parseConfiguration(JSON.stringify(BASIS))).toEqual({ kind: 'basis', basis: BASIS });
    });

    it('reads any other object as the selection of the configuration file', () => {
        expect(parseConfiguration('{"option-1":"3"}')).toEqual({ kind: 'static', selection: { 'option-1': '3' } });
    });

    it('reads a missing configuration as an empty selection of the configuration file', () => {
        const consoleError = vi.spyOn(console, 'error').mockImplementation(() => undefined);

        expect(parseConfiguration('')).toEqual({ kind: 'static', selection: {} });
        expect(parseConfiguration(null)).toEqual({ kind: 'static', selection: {} });
        expect(consoleError).not.toHaveBeenCalled();
    });

    it('reads a broken configuration as an empty selection of the configuration file and logs it', () => {
        const consoleError = vi.spyOn(console, 'error').mockImplementation(() => undefined);

        expect(parseConfiguration('{"option-1":')).toEqual({ kind: 'static', selection: {} });
        expect(parseConfiguration('"text"')).toEqual({ kind: 'static', selection: {} });
        expect(consoleError).toHaveBeenCalledTimes(2);
    });

    it('rejects a basis or a document without groups and logs it', () => {
        const consoleError = vi.spyOn(console, 'error').mockImplementation(() => undefined);

        expect(parseConfiguration('{"schemaVersion":"1.0"}')).toEqual({ kind: 'invalid' });
        expect(parseConfiguration('{"documentVersion":"1.0","basis":{"schemaVersion":"1.0"},"selection":{}}')).toEqual({
            kind: 'invalid',
        });
        expect(consoleError).toHaveBeenCalledTimes(2);
    });

    it('creates the configuration document of a selection', () => {
        expect(createConfigurationDocument(BASIS as never, 'hash', { motor: 'atex' })).toEqual({
            documentVersion: '1.0',
            basisHash: 'hash',
            basis: BASIS,
            selection: { motor: 'atex' },
        });
    });

    it('serializes the configuration document of each selection like the document itself', () => {
        const serialize = createConfigurationDocumentSerializer(BASIS as never, 'hash');

        for (const selection of [{}, { motor: 'atex' }, { motor: 'atex', seal: 'viton' }]) {
            expect(serialize(selection)).toBe(
                JSON.stringify(createConfigurationDocument(BASIS as never, 'hash', selection)),
            );
        }
        expect(createConfigurationDocumentSerializer(BASIS as never, null)({})).toBe(
            JSON.stringify(createConfigurationDocument(BASIS as never, null, {})),
        );
    });
});
