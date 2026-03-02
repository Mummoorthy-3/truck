// Mock for Electron — allows Jest to run without Electron runtime
module.exports = {
    app: {
        getPath: jest.fn(() => '/tmp/track-management-test'),
    },
    ipcMain: {
        handle: jest.fn(),
        on: jest.fn(),
    },
    BrowserWindow: jest.fn(() => ({
        loadFile: jest.fn(),
        webContents: { on: jest.fn(), send: jest.fn() },
        destroy: jest.fn(),
    })),
};
