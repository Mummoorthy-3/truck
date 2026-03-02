// Mock for better-sqlite3 — bypasses native addon requirement in test environment
const mockDb = {
    pragma: jest.fn(),
    exec: jest.fn(),
    prepare: jest.fn(() => ({
        run: jest.fn(),
        get: jest.fn(),
        all: jest.fn(() => []),
    })),
    close: jest.fn(),
};

const Database = jest.fn(() => mockDb);
module.exports = Database;
